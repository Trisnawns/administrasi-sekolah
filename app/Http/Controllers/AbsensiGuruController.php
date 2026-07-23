<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\IzinGuru;
use Illuminate\Http\Request;

class AbsensiGuruController extends Controller
{
    /**
     * Display a listing of the resource for Super Admin (Presensi Per Mapel).
     */
    public function indexAdmin(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        
        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $timestamp = strtotime($tanggal);
        $namaHari = $hariMap[date('l', $timestamp)] ?? 'Senin';

        // Auto-sync izin guru yang disetujui pada tanggal ini ke dalam absensi_guru
        $approvedIzins = IzinGuru::where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal)
            ->get();

        $izinController = new IzinGuruController();
        foreach ($approvedIzins as $izin) {
            $izinController->syncAbsensiGuruDariIzin($izin);
        }

        // Ambil seluruh jadwal mengajar pada tanggal/hari tersebut (hanya mapel aktif)
        $jadwals = JadwalPelajaran::with(['guru', 'kelas', 'mataPelajaran'])
            ->where('hari', $namaHari)
            ->whereHas('mataPelajaran', function($q) {
                $q->where('status', 'aktif');
            })
            ->orderBy('jam_mulai')
            ->get();

        // Ambil data presensi guru per jadwal pada tanggal tersebut
        $absensi = AbsensiGuru::with(['guru', 'jadwal'])
            ->where('tanggal', $tanggal)
            ->get()
            ->keyBy('jadwal_id');

        return view('absensi-guru.index', compact('jadwals', 'absensi', 'tanggal', 'namaHari'));
    }

    /**
     * Store/Update mass absensi oleh Admin.
     */
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
        ]);

        foreach ($request->absensi as $jadwalId => $data) {
            $jadwal = JadwalPelajaran::find($jadwalId);
            if (!$jadwal) continue;

            if (isset($data['status'])) {
                AbsensiGuru::updateOrCreate(
                    [
                        'guru_id'   => $jadwal->guru_id,
                        'jadwal_id' => $jadwalId,
                        'tanggal'   => $request->tanggal,
                    ],
                    [
                        'status'      => $data['status'],
                        'jam_checkin' => $data['status'] === 'hadir' ? ($data['jam_checkin'] ?? date('H:i:s')) : null,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Rekap absensi guru per mata pelajaran berhasil diperbarui.');
    }

    /**
     * Presensi Mandiri (Check-in Selfie) per Jadwal Mata Pelajaran oleh Guru.
     */
    public function checkinGuru(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal_pelajarans,id',
        ]);

        $user = auth()->user();
        $guru = $user->guru;

        $jadwal = JadwalPelajaran::with('mataPelajaran')->find($request->jadwal_id);

        if (!$jadwal || ($jadwal->mataPelajaran && $jadwal->mataPelajaran->status === 'nonaktif')) {
            return redirect()->back()->with('error', 'Jadwal atau mata pelajaran ini sedang tidak aktif.');
        }

        // Fallback untuk Super Admin jika sedang menguji fitur presensi guru
        if (!$guru && $user->hasRole('super_admin')) {
            $guru = $jadwal->guru ?? Guru::first();
        }

        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $hariIni = date('Y-m-d');

        // Cek apakah jadwal ini sudah dilakukan presensi selfie
        $sudahAbsen = AbsensiGuru::where('guru_id', $guru->id)
            ->where('jadwal_id', $jadwal->id)
            ->where('tanggal', $hariIni)
            ->first();

        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Anda sudah melakukan presensi selfie untuk jadwal mata pelajaran ini.');
        }

        // Simpan foto selfie (Base64 dari kamera webcam)
        $fotoPath = null;
        if ($request->filled('foto_webcam')) {
            $imgData = $request->foto_webcam;
            $imageParts = explode(";base64,", $imgData);
            if (count($imageParts) == 2) {
                $imageBase64 = base64_decode($imageParts[1]);
                $fileName = 'selfie-' . $guru->id . '-j' . $jadwal->id . '-' . time() . '.jpg';
                $fotoPath = 'selfie-guru/' . $fileName;
                \Storage::disk('public')->put($fotoPath, $imageBase64);
            }
        }

        // Simpan presensi per jadwal
        AbsensiGuru::create([
            'guru_id'     => $guru->id,
            'jadwal_id'   => $jadwal->id,
            'tanggal'     => $hariIni,
            'status'      => 'hadir',
            'jam_checkin' => date('H:i:s'),
            'foto_selfie' => $fotoPath,
        ]);

        return redirect()->back()->with('success', 'Presensi selfie untuk mata pelajaran ' . ($jadwal->mataPelajaran->nama_mapel ?? '') . ' berhasil dicatat!');
    }
}
