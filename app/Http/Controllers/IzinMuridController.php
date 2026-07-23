<?php

namespace App\Http\Controllers;

use App\Models\IzinMurid;
use App\Models\JadwalPelajaran;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class IzinMuridController extends Controller
{
    public function create()
    {
        return view('izin-murid.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date',
            'jenis'      => 'required|in:izin,sakit',
            'keterangan' => 'required|string|max:255',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'foto_bukti.mimes' => 'Upload Ditolak: Format file tidak didukung! Pastikan menggunakan JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto_bukti.image' => 'File bukti harus berupa gambar.',
            'foto_bukti.max'   => 'Ukuran foto maksimal 10MB.',
        ]);

        $tanggalIzin = \Carbon\Carbon::parse($request->tanggal);
        $batasWaktu  = $tanggalIzin->copy()->addDay()->setTime(20, 0, 0);

        if (now()->greaterThan($batasWaktu)) {
            return redirect()->back()->withInput()->with('error', 'Pengajuan izin melebihi batas waktu maksimal (H+1 Pukul 20.00).');
        }

        $murid = auth()->user()->murid;

        if (!$murid) {
            return redirect()->back()->with('error', 'Data murid tidak ditemukan.');
        }

        $buktiPath = null;
        if ($request->hasFile('foto_bukti')) {
            $buktiPath = $request->file('foto_bukti')->store('bukti-izin-murid', 'public');
        }

        $hariMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
        $namaHari = $hariMap[$tanggalIzin->format('l')];

        // Hanya ambil jadwal pelajaran yang MATA PELAJARAN-NYA AKTIF
        $jadwals = JadwalPelajaran::where('kelas_id', $murid->kelas_id)
                                  ->where('hari', $namaHari)
                                  ->whereHas('mataPelajaran', function($q) {
                                      $q->where('status', 'aktif');
                                  })
                                  ->get();

        if ($jadwals->count() > 0) {
            foreach ($jadwals as $j) {
                $izinObj = IzinMurid::updateOrCreate(
                    [
                        'murid_id'  => $murid->id,
                        'jadwal_id' => $j->id,
                        'tanggal'   => $request->tanggal,
                    ],
                    [
                        'jenis'      => $request->jenis,
                        'keterangan' => $request->keterangan,
                        'foto_bukti' => $buktiPath,
                        'status'     => 'pending',
                    ]
                );

                // Kirim notifikasi ke Guru Pengajar Mapel
                if ($j->guru && $j->guru->user) {
                    $namaMapel = $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : 'Pelajaran';
                    Notifikasi::kirim(
                        $j->guru->user->id,
                        'Ada Izin Masuk dari Murid',
                        'Murid ' . $murid->nama . ' mengajukan ' . strtoupper($request->jenis) . ' untuk mapel ' . $namaMapel . ' tanggal ' . $tanggalIzin->isoFormat('D MMM Y'),
                        route('izin-murid.review', $izinObj->id)
                    );
                }
            }
        } else {
            IzinMurid::updateOrCreate(
                [
                    'murid_id'  => $murid->id,
                    'jadwal_id' => null,
                    'tanggal'   => $request->tanggal,
                ],
                [
                    'jenis'      => $request->jenis,
                    'keterangan' => $request->keterangan,
                    'foto_bukti' => $buktiPath,
                    'status'     => 'pending',
                ]
            );
        }

        return redirect()->route('izin-murid.history')
                         ->with('success', 'Pengajuan izin berhasil dikirim ke seluruh Guru Mata Pelajaran hari tersebut.');
    }

    public function history()
    {
        $murid = auth()->user()->murid;
        $izins = collect();

        $totalMapelHariIni = 0;
        $disetujuiCount = 0;

        if ($murid) {
            $izins = IzinMurid::with(['jadwal.mataPelajaran', 'jadwal.guru'])
                ->where('murid_id', $murid->id)
                ->where(function($q) {
                    $q->whereNull('jadwal_id')
                      ->orWhereHas('jadwal.mataPelajaran', function($qMapel) {
                          $qMapel->where('status', 'aktif');
                      });
                })
                ->latest()
                ->paginate(15);

            if ($murid->kelas_id) {
                $hariMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
                $namaHari = $hariMap[date('l')];

                $totalMapelHariIni = JadwalPelajaran::where('kelas_id', $murid->kelas_id)
                                                    ->where('hari', $namaHari)
                                                    ->whereHas('mataPelajaran', function($q) {
                                                        $q->where('status', 'aktif');
                                                    })
                                                    ->count();

                $disetujuiCount = IzinMurid::where('murid_id', $murid->id)
                                           ->where('tanggal', date('Y-m-d'))
                                           ->where('status', 'disetujui')
                                           ->where(function($q) {
                                               $q->whereNull('jadwal_id')
                                                 ->orWhereHas('jadwal.mataPelajaran', function($qMapel) {
                                                     $qMapel->where('status', 'aktif');
                                                 });
                                           })
                                           ->count();
            }
        }

        return view('izin-murid.history', compact('izins', 'totalMapelHariIni', 'disetujuiCount'));
    }

    public function kelola()
    {
        $user = auth()->user();
        $guru = $user->guru;

        $query = IzinMurid::with(['murid.kelas', 'jadwal.mataPelajaran', 'guru'])
            ->where(function($q) {
                $q->whereNull('jadwal_id')
                  ->orWhereHas('jadwal.mataPelajaran', function($qMapel) {
                      $qMapel->where('status', 'aktif');
                  });
            });

        if ($user->hasRole('guru') && $guru) {
            $kelasWaliIds = $guru->kelas->pluck('id')->toArray();

            $query->where(function($q) use ($guru, $kelasWaliIds) {
                $q->whereHas('jadwal', function($qJadwal) use ($guru) {
                    $qJadwal->where('guru_id', $guru->id);
                });

                if (!empty($kelasWaliIds)) {
                    $q->orWhereHas('murid', function($qMurid) use ($kelasWaliIds) {
                        $qMurid->whereIn('kelas_id', $kelasWaliIds);
                    });
                }
            });
        }

        $izins = $query->latest()->paginate(10);
        return view('izin-murid.kelola', compact('izins'));
    }

    public function review($id)
    {
        $izin = IzinMurid::with(['murid.kelas', 'jadwal.mataPelajaran', 'guru'])->findOrFail($id);
        return view('izin-murid.review', compact('izin'));
    }

    public function proses(Request $request, $id)
    {
        $request->validate([
            'status'       => 'required|in:disetujui,ditolak',
            'catatan_guru' => 'nullable|string|max:255',
        ]);

        $izin = IzinMurid::with(['murid.user', 'jadwal.mataPelajaran'])->findOrFail($id);
        $guru = auth()->user()->guru;

        // Terapkan ke semua izin murid di hari yang sama
        IzinMurid::where('murid_id', $izin->murid_id)
                 ->where('tanggal', $izin->tanggal)
                 ->update([
                     'status'        => $request->status,
                     'catatan_guru'  => $request->catatan_guru,
                     'diproses_oleh' => $guru ? $guru->id : null,
                     'diproses_at'   => now(),
                 ]);

        // Hitung progress disetujui hari ini untuk murid tersebut (hanya mapel aktif)
        $totalMapelHariIni = 1;
        $disetujuiCount = 1;
        if ($izin->murid && $izin->murid->kelas_id) {
            $tanggalObj = \Carbon\Carbon::parse($izin->tanggal);
            $hariMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
            $namaHari = $hariMap[$tanggalObj->format('l')];

            $totalMapelHariIni = JadwalPelajaran::where('kelas_id', $izin->murid->kelas_id)
                ->where('hari', $namaHari)
                ->whereHas('mataPelajaran', function($q) {
                    $q->where('status', 'aktif');
                })
                ->count();

            $disetujuiCount = IzinMurid::where('murid_id', $izin->murid_id)
                ->where('tanggal', $izin->tanggal)
                ->where('status', 'disetujui')
                ->where(function($q) {
                    $q->whereNull('jadwal_id')
                      ->orWhereHas('jadwal.mataPelajaran', function($qMapel) {
                          $qMapel->where('status', 'aktif');
                      });
                })
                ->count();
        }

        $namaMapel = $izin->jadwal && $izin->jadwal->mataPelajaran ? $izin->jadwal->mataPelajaran->nama_mapel : 'Mapel';

        // Kirim Notifikasi ke Murid
        if ($izin->murid && $izin->murid->user) {
            if ($request->status === 'disetujui') {
                Notifikasi::kirim(
                    $izin->murid->user->id,
                    'Izin Disetujui',
                    'Izin Anda tanggal ' . $tanggalObj->isoFormat('D MMM Y') . ' telah disetujui. Semua mata pelajaran hari ini otomatis disetujui.',
                    route('izin-murid.history')
                );
            } else {
                Notifikasi::kirim(
                    $izin->murid->user->id,
                    'Izin Ditolak',
                    'Izin Anda tanggal ' . $tanggalObj->isoFormat('D MMM Y') . ' ditolak. Catatan: ' . ($request->catatan_guru ?? 'Tidak ada catatan'),
                    route('izin-murid.history')
                );
            }
        }

        $pesanNotif = $request->status === 'disetujui'
            ? 'Pengajuan izin murid untuk hari tersebut berhasil disetujui.'
            : 'Pengajuan izin murid untuk hari tersebut ditolak.';

        return redirect()->route('izin-murid.kelola')->with('success', $pesanNotif);
    }
}