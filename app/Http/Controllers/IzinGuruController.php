<?php

namespace App\Http\Controllers;

use App\Models\IzinGuru;
use App\Models\AbsensiGuru;
use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IzinGuruController extends Controller
{
    // Form pengajuan izin (Guru)
    public function create()
    {
        return view('izin-guru.create');
    }

    // Simpan pengajuan izin (Guru)
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis'           => 'required|in:izin,sakit,cuti,tugas_luar',
            'keterangan'      => 'required|string|max:255',
            'foto_bukti'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'foto_bukti.mimes' => 'Upload Ditolak: Format file tidak didukung! Pastikan menggunakan JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto_bukti.image' => 'File bukti harus berupa gambar.',
            'foto_bukti.max'   => 'Ukuran foto maksimal 10MB.',
        ]);

        $guru = auth()->user()->guru;

        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $buktiPath = null;
        if ($request->hasFile('foto_bukti')) {
            $buktiPath = $request->file('foto_bukti')->store('bukti-izin-guru', 'public');
        }

        IzinGuru::create([
            'guru_id'         => $guru->id,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis'           => $request->jenis,
            'keterangan'      => $request->keterangan,
            'foto_bukti'      => $buktiPath,
            'status'          => 'pending',
        ]);

        return redirect()->route('izin-guru.history')
                         ->with('success', 'Pengajuan izin/cuti mengajar berhasil dikirim.');
    }

    // Riwayat izin (Guru)
    public function history()
    {
        $guru = auth()->user()->guru;
        $izins = $guru ? IzinGuru::where('guru_id', $guru->id)->latest()->paginate(10) : collect();

        return view('izin-guru.history', compact('izins'));
    }

    // Kelola & persetujuan izin guru (Super Admin)
    public function kelola()
    {
        $izins = IzinGuru::with(['guru', 'admin'])->latest()->paginate(10);
        return view('izin-guru.kelola', compact('izins'));
    }

    // Proses persetujuan (Super Admin)
    public function proses(Request $request, $id)
    {
        $request->validate([
            'status'        => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:255',
        ]);

        $izin = IzinGuru::findOrFail($id);

        $izin->update([
            'status'        => $request->status,
            'catatan_admin' => $request->catatan_admin,
            'diproses_oleh' => auth()->id(),
            'diproses_at'   => now(),
        ]);

        // Jika disetujui, otomatis sinkronkan data absensi guru per mapel
        if ($request->status === 'disetujui') {
            $this->syncAbsensiGuruDariIzin($izin);
        }

        return redirect()->back()->with('success', 'Status permohonan izin guru berhasil diperbarui dan disinkronkan ke rekap absensi.');
    }

    /**
     * Helper untuk sinkronisasi izin yang disetujui ke dalam tabel absensi_guru per jadwal
     */
    public function syncAbsensiGuruDariIzin($izin)
    {
        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];

        $start = Carbon::parse($izin->tanggal_mulai);
        $end = Carbon::parse($izin->tanggal_selesai);

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $tanggalStr = $date->format('Y-m-d');
            $namaHari = $hariMap[$date->format('l')] ?? 'Senin';

            // Cari jadwal mengajar guru pada hari tersebut
            $jadwals = JadwalPelajaran::where('guru_id', $izin->guru_id)
                ->where('hari', $namaHari)
                ->get();

            $statusAbsen = in_array($izin->jenis, ['sakit', 'izin', 'cuti', 'tugas_luar']) ? $izin->jenis : 'izin';

            if ($jadwals->count() > 0) {
                foreach ($jadwals as $j) {
                    AbsensiGuru::updateOrCreate(
                        [
                            'guru_id'   => $izin->guru_id,
                            'jadwal_id' => $j->id,
                            'tanggal'   => $tanggalStr,
                        ],
                        [
                            'status'      => $statusAbsen,
                            'jam_checkin' => null,
                        ]
                    );
                }
            } else {
                AbsensiGuru::updateOrCreate(
                    [
                        'guru_id'   => $izin->guru_id,
                        'jadwal_id' => null,
                        'tanggal'   => $tanggalStr,
                    ],
                    [
                        'status'      => $statusAbsen,
                        'jam_checkin' => null,
                    ]
                );
            }
        }
    }
}
