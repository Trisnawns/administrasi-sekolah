<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Murid;
use App\Models\Guru;
use App\Models\AbsensiMurid;
use App\Models\AbsensiGuru;
use App\Models\IzinGuru;
use App\Models\IzinMurid;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Halaman Laporan Absensi Murid Per Kelas
    public function absensiMurid(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $kelasId = $request->get('kelas_id');

        $kelases = Kelas::orderBy('nama_kelas')->get();
        $rekapData = collect();
        $kelasSelected = null;

        if ($kelasId) {
            $kelasSelected = Kelas::find($kelasId);
            $murid = Murid::where('kelas_id', $kelasId)->where('status', 'aktif')->orderByRaw('CAST(nis AS UNSIGNED) ASC')->orderBy('nis', 'asc')->get();

            foreach ($murid as $m) {
                $hadir = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'hadir')->count();
                $terlambat = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'terlambat')->count();
                $izin = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'izin')->count();
                $sakit = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'sakit')->count();
                $alpa = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->whereIn('status', ['alpa', 'alpha'])->count();

                $rekapData->push([
                    'murid'     => $m,
                    'hadir'     => $hadir,
                    'terlambat' => $terlambat,
                    'izin'      => $izin,
                    'sakit'     => $sakit,
                    'alpa'      => $alpa,
                ]);
            }
        }

        return view('laporan.absensi-murid', compact('kelases', 'rekapData', 'bulan', 'tahun', 'kelasId', 'kelasSelected'));
    }

    // Cetak Laporan Absensi Murid
    public function cetakAbsensiMurid(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $kelasId = $request->get('kelas_id');

        $kelas = Kelas::findOrFail($kelasId);
        $murids = Murid::where('kelas_id', $kelasId)->where('status', 'aktif')->orderByRaw('CAST(nis AS UNSIGNED) ASC')->orderBy('nis', 'asc')->get();
        $rekapData = collect();
        $pengaturan = Pengaturan::first();

        foreach ($murids as $m) {
            $hadir = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'hadir')->count();
            $terlambat = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'terlambat')->count();
            $izin = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'izin')->count();
            $sakit = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'sakit')->count();
            $alpa = AbsensiMurid::where('murid_id', $m->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->whereIn('status', ['alpa', 'alpha'])->count();

            $rekapData->push([
                'murid'     => $m,
                'hadir'     => $hadir,
                'terlambat' => $terlambat,
                'izin'      => $izin,
                'sakit'     => $sakit,
                'alpa'      => $alpa,
            ]);
        }

        return view('laporan.cetak-absensi-murid', compact('kelas', 'rekapData', 'bulan', 'tahun', 'pengaturan'));
    }

    // Halaman Laporan Kehadiran Guru
    public function absensiGuru(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $gurus = Guru::where('status', 'aktif')->orderByRaw('CAST(nip AS UNSIGNED) ASC')->orderBy('nip', 'asc')->get();
        $rekapData = collect();

        foreach ($gurus as $g) {
            $hadir = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'hadir')->count();
            $izin = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'izin')->count();
            $sakit = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'sakit')->count();
            $cuti = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'cuti')->count();
            $tugasLuar = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'tugas_luar')->count();
            $alpa = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->whereIn('status', ['alpa', 'alpha'])->count();

            $rekapData->push([
                'guru'       => $g,
                'hadir'      => $hadir,
                'izin'       => $izin,
                'sakit'      => $sakit,
                'cuti'       => $cuti,
                'tugas_luar' => $tugasLuar,
                'alpa'       => $alpa,
            ]);
        }

        return view('laporan.absensi-guru', compact('rekapData', 'bulan', 'tahun'));
    }

    // Cetak Laporan Kehadiran Guru
    public function cetakAbsensiGuru(Request $request)
    {
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $gurus = Guru::where('status', 'aktif')->orderByRaw('CAST(nip AS UNSIGNED) ASC')->orderBy('nip', 'asc')->get();
        $rekapData = collect();
        $pengaturan = Pengaturan::first();

        foreach ($gurus as $g) {
            $hadir = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'hadir')->count();
            $izin = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'izin')->count();
            $sakit = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'sakit')->count();
            $cuti = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'cuti')->count();
            $tugasLuar = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->where('status', 'tugas_luar')->count();
            $alpa = AbsensiGuru::where('guru_id', $g->id)->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->whereIn('status', ['alpa', 'alpha'])->count();

            $rekapData->push([
                'guru'       => $g,
                'hadir'      => $hadir,
                'izin'       => $izin,
                'sakit'      => $sakit,
                'cuti'       => $cuti,
                'tugas_luar' => $tugasLuar,
                'alpa'       => $alpa,
            ]);
        }

        return view('laporan.cetak-absensi-guru', compact('rekapData', 'bulan', 'tahun', 'pengaturan'));
    }

    // Halaman Laporan Izin (Murid & Guru)
    public function izin(Request $request)
    {
        $kategori = $request->get('kategori', 'murid');
        $status = $request->get('status', 'all');

        if ($kategori === 'guru') {
            $query = IzinGuru::with(['guru'])->latest();
            if ($status !== 'all') {
                $query->where('status', $status);
            }
            $dataIzin = $query->paginate(15);
        } else {
            $query = IzinMurid::with(['murid.kelas', 'jadwal.mataPelajaran', 'guru'])->latest();
            if ($status !== 'all') {
                $query->where('status', $status);
            }
            $dataIzin = $query->paginate(15);
        }

        return view('laporan.izin', compact('dataIzin', 'kategori', 'status'));
    }

    // Cetak Laporan Izin (PDF / Print)
    public function cetakIzin(Request $request)
    {
        $kategori = $request->get('kategori', 'murid');
        $status = $request->get('status', 'all');
        $pengaturan = Pengaturan::first();

        if ($kategori === 'guru') {
            $query = IzinGuru::with(['guru'])->latest();
            if ($status !== 'all') {
                $query->where('status', $status);
            }
            $dataIzin = $query->get();
        } else {
            $query = IzinMurid::with(['murid.kelas', 'jadwal.mataPelajaran', 'guru'])->latest();
            if ($status !== 'all') {
                $query->where('status', $status);
            }
            $dataIzin = $query->get();
        }

        return view('laporan.cetak-izin', compact('dataIzin', 'kategori', 'status', 'pengaturan'));
    }
}
