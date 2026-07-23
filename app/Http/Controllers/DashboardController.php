<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Murid;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\AbsensiGuru;
use App\Models\IzinGuru;
use App\Models\IzinMurid;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalGuru           = Guru::count();
        $totalMurid          = Murid::count();
        $totalKelas          = Kelas::count();
        $totalMapel          = MataPelajaran::count();
        $guruAktif           = Guru::where('status', 'aktif')->count();
        $muridAktif          = Murid::where('status', 'aktif')->count();
        $presensiGuruHariIni = AbsensiGuru::where('tanggal', date('Y-m-d'))->where('status', 'hadir')->count();
        $izinGuruPending     = IzinGuru::where('status', 'pending')->count();
        $izinMuridPending    = IzinMurid::where('status', 'pending')->count();

        return view('dashboard.admin', compact(
            'totalGuru',
            'totalMurid',
            'totalKelas',
            'totalMapel',
            'guruAktif',
            'muridAktif',
            'presensiGuruHariIni',
            'izinGuruPending',
            'izinMuridPending'
        ));
    }

    public function guru()
    {
        $user = auth()->user();
        $guru = $user->guru;

        // Fallback untuk Super Admin agar dapat melihat & menguji tampilan Dashboard Guru
        if (!$guru && $user->hasRole('super_admin')) {
            $guru = Guru::first();
        }

        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $namaHari = $hariMap[date('l')];
        $tanggalHariIni = date('Y-m-d');

        $jadwalsHariIni = collect();
        $absenGuruPerJadwal = collect();

        if ($guru) {
            $jadwalsHariIni = JadwalPelajaran::with(['kelas', 'mataPelajaran'])
                ->where('guru_id', $guru->id)
                ->where('hari', $namaHari)
                ->whereHas('mataPelajaran', function($q) {
                    $q->where('status', 'aktif');
                })
                ->orderBy('jam_mulai')
                ->get();

            $absenGuruPerJadwal = AbsensiGuru::where('guru_id', $guru->id)
                ->where('tanggal', $tanggalHariIni)
                ->whereIn('jadwal_id', $jadwalsHariIni->pluck('id'))
                ->get()
                ->keyBy('jadwal_id');
        }

        return view('dashboard.guru', compact('guru', 'namaHari', 'tanggalHariIni', 'jadwalsHariIni', 'absenGuruPerJadwal'));
    }

    public function murid()
    {
        return view('dashboard.murid');
    }
}
