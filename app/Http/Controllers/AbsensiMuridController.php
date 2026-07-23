<?php

namespace App\Http\Controllers;

use App\Models\AbsensiMurid;
use App\Models\AbsensiGuru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\IzinMurid;
use Illuminate\Http\Request;

class AbsensiMuridController extends Controller
{
    // Halaman "Absensi Hari Ini" (Daftar Jadwal Mengajar Guru Hari Ini - Hanya Mapel Aktif)
    public function hariIni()
    {
        $user = auth()->user();
        $guru = $user->guru;

        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $namaHari = $hariMap[date('l')];
        $tanggalHariIni = date('Y-m-d');

        $query = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                                ->whereHas('mataPelajaran', function($q) {
                                    $q->where('status', 'aktif');
                                })
                                ->where('hari', $namaHari);

        if ($user->hasRole('guru') && $guru) {
            $query->where('guru_id', $guru->id);
        }

        $jadwals = $query->orderBy('jam_mulai')->get();

        // Cek jadwal mana yang sudah di-absen hari ini oleh guru (absensi murid)
        $sudahAbsenJadwalIds = AbsensiMurid::where('tanggal', $tanggalHariIni)
                                           ->pluck('jadwal_id')
                                           ->unique()
                                           ->toArray();

        // Cek presensi selfie guru per jadwal hari ini
        $absenGuruPerJadwal = collect();
        if ($guru) {
            $absenGuruPerJadwal = AbsensiGuru::where('guru_id', $guru->id)
                                             ->where('tanggal', $tanggalHariIni)
                                             ->whereIn('jadwal_id', $jadwals->pluck('id'))
                                             ->get()
                                             ->keyBy('jadwal_id');
        }

        return view('absensi-murid.hari-ini', compact('jadwals', 'namaHari', 'tanggalHariIni', 'sudahAbsenJadwalIds', 'absenGuruPerJadwal'));
    }

    // Form Input Absensi Murid per Jadwal (/absensi/input/{jadwal_id})
    public function inputJadwal(JadwalPelajaran $jadwal, Request $request)
    {
        $jadwal->load(['kelas', 'mataPelajaran', 'guru']);
        
        // Proteksi: Jika mata pelajaran nonaktif, batalkan input absensi
        if ($jadwal->mataPelajaran && $jadwal->mataPelajaran->status === 'nonaktif') {
            return redirect()->route('absensi-murid.hari-ini')
                             ->with('error', 'Mata pelajaran ini sedang nonaktif dan tidak dapat diabsen.');
        }

        $tanggal = $request->get('tanggal', date('Y-m-d'));

        // Ambil murid di kelas ini
        $murids = Murid::where('kelas_id', $jadwal->kelas_id)
                       ->where('status', 'aktif')
                       ->orderBy('nama')
                       ->get();

        // Ambil data absensi yang sudah tercatat untuk jadwal ini
        $absensi = AbsensiMurid::where('jadwal_id', $jadwal->id)
                               ->where('tanggal', $tanggal)
                               ->get()
                               ->keyBy('murid_id');

        // Ambil data izin murid yang DISETUJUI KHUSUS untuk jadwal ini / tanggal ini
        $izinDisetujui = IzinMurid::whereIn('murid_id', $murids->pluck('id'))
                                  ->where('tanggal', $tanggal)
                                  ->where('status', 'disetujui')
                                  ->where(function($q) use ($jadwal) {
                                      $q->where('jadwal_id', $jadwal->id)
                                        ->orWhereNull('jadwal_id');
                                  })
                                  ->get()
                                  ->keyBy('murid_id');

        return view('absensi-murid.input-jadwal', compact('jadwal', 'murids', 'absensi', 'izinDisetujui', 'tanggal'));
    }

    // Simpan Absensi per Jadwal
    public function storeJadwal(Request $request, JadwalPelajaran $jadwal)
    {
        if ($jadwal->mataPelajaran && $jadwal->mataPelajaran->status === 'nonaktif') {
            return redirect()->route('absensi-murid.hari-ini')
                             ->with('error', 'Mata pelajaran ini sedang nonaktif.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
        ]);

        $guru = auth()->user()->guru;
        $tanggal = $request->tanggal;

        foreach ($request->absensi as $muridId => $data) {
            $status = $data['status'] ?? 'alpa';

            AbsensiMurid::updateOrCreate(
                [
                    'jadwal_id' => $jadwal->id,
                    'murid_id'  => $muridId,
                    'tanggal'   => $tanggal,
                ],
                [
                    'status'       => $status,
                    'dicatat_oleh' => $guru ? $guru->id : null,
                    'keterangan'   => $data['keterangan'] ?? null,
                ]
            );
        }

        return redirect()->route('absensi-murid.hari-ini')
                         ->with('success', 'Absensi murid untuk mata pelajaran ' . ($jadwal->mataPelajaran->nama_mapel ?? '') . ' berhasil disimpan.');
    }

    // Rekap Absensi Murid Per Kelas (Admin & Guru)
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $kelasId = $request->get('kelas_id');

        $kelases = Kelas::orderBy('nama_kelas')->get();
        $murids = collect();
        $absensi = collect();

        if ($kelasId) {
            $murids = Murid::where('kelas_id', $kelasId)->where('status', 'aktif')->orderBy('nama')->get();
            $absensi = AbsensiMurid::where('tanggal', $tanggal)
                                   ->whereIn('murid_id', $murids->pluck('id'))
                                   ->get()
                                   ->keyBy('murid_id');
        }

        return view('absensi-murid.index', compact('kelases', 'murids', 'absensi', 'tanggal', 'kelasId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
        ]);

        $guru = auth()->user()->guru;
        $tanggal = $request->tanggal;

        foreach ($request->absensi as $muridId => $data) {
            $status = $data['status'] ?? 'alpa';

            AbsensiMurid::updateOrCreate(
                [
                    'murid_id' => $muridId,
                    'tanggal'  => $tanggal,
                ],
                [
                    'status'       => $status,
                    'dicatat_oleh' => $guru ? $guru->id : null,
                    'keterangan'   => $data['keterangan'] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Rekap absensi murid berhasil disimpan.');
    }
}