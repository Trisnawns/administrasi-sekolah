<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    /**
     * Display a listing of the resource grouped by Day (Senin - Jumat).
     */
    public function index(Request $request)
    {
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $activeHari = $request->get('hari', 'Senin');

        if (!in_array($activeHari, $hariList)) {
            $activeHari = 'Senin';
        }

        $query = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'guru']);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $allJadwals = $query->orderBy('jam_mulai')->get();
        $jadwalsGrouped = $allJadwals->groupBy('hari');

        $kelases = Kelas::orderBy('nama_kelas')->get();

        return view('jadwal-pelajaran.index', compact('jadwalsGrouped', 'kelases', 'hariList', 'activeHari'));
    }

    /**
     * Display personal schedule for logged in Guru / Murid (Hanya Mapel Aktif).
     */
    public function jadwalSaya(Request $request)
    {
        $user = auth()->user();
        $query = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'guru'])
                                ->whereHas('mataPelajaran', function($q) {
                                    $q->where('status', 'aktif');
                                });

        if ($user->hasRole('guru') && $user->guru) {
            $query->where('guru_id', $user->guru->id);
        } elseif ($user->hasRole('murid') && $user->murid) {
            $query->where('kelas_id', $user->murid->kelas_id);
        }

        if ($request->filled('hari') && $request->hari !== 'semua') {
            $query->where('hari', $request->hari);
        }

        $jadwalsGrouped = $query->whereIn('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
                               ->orderBy('jam_mulai')
                               ->get()
                               ->groupBy('hari');

        return view('jadwal-pelajaran.saya', compact('jadwalsGrouped'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        $mapels  = MataPelajaran::where('status', 'aktif')->orderBy('nama_mapel')->get();
        $gurus   = Guru::where('status', 'aktif')->orderBy('nama')->get();

        return view('jadwal-pelajaran.create', compact('kelases', 'mapels', 'gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id'           => 'required|exists:gurus,id',
            'hari'              => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam_mulai'         => 'required',
            'jam_selesai'       => 'required|after:jam_mulai',
            'ruangan'           => 'nullable|string|max:50',
        ]);

        // Cek apakah Mapel yang dipilih statusnya aktif
        $mapel = MataPelajaran::find($request->mata_pelajaran_id);
        if ($mapel && $mapel->status === 'nonaktif') {
            return redirect()->back()->withInput()->with('error', 'Mata pelajaran "' . $mapel->nama_mapel . '" sedang nonaktif dan tidak dapat dijadwalkan.');
        }

        // Cek Bentrokan Jadwal (Guru, Kelas, dan Ruangan)
        $conflictError = $this->checkConflict($request);
        if ($conflictError) {
            return redirect()->back()->withInput()->with('error', $conflictError);
        }

        JadwalPelajaran::create([
            'kelas_id'          => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id'           => $request->guru_id,
            'hari'              => $request->hari,
            'jam_mulai'         => $request->jam_mulai,
            'jam_selesai'       => $request->jam_selesai,
            'ruangan'           => $request->ruangan,
        ]);

        return redirect()->route('jadwal-pelajaran.index', ['hari' => $request->hari])
                         ->with('success', 'Jadwal pelajaran hari ' . $request->hari . ' berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load(['kelas', 'mataPelajaran', 'guru']);
        return view('jadwal-pelajaran.show', compact('jadwalPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JadwalPelajaran $jadwalPelajaran)
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        $mapels  = MataPelajaran::where('status', 'aktif')->orderBy('nama_mapel')->get();
        $gurus   = Guru::where('status', 'aktif')->orderBy('nama')->get();

        return view('jadwal-pelajaran.edit', compact('jadwalPelajaran', 'kelases', 'mapels', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JadwalPelajaran $jadwalPelajaran)
    {
        $request->validate([
            'kelas_id'          => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id'           => 'required|exists:gurus,id',
            'hari'              => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam_mulai'         => 'required',
            'jam_selesai'       => 'required|after:jam_mulai',
            'ruangan'           => 'nullable|string|max:50',
        ]);

        // Cek apakah Mapel yang dipilih statusnya aktif
        $mapel = MataPelajaran::find($request->mata_pelajaran_id);
        if ($mapel && $mapel->status === 'nonaktif') {
            return redirect()->back()->withInput()->with('error', 'Mata pelajaran "' . $mapel->nama_mapel . '" sedang nonaktif.');
        }

        // Cek Bentrokan Jadwal (Guru, Kelas, dan Ruangan)
        $conflictError = $this->checkConflict($request, $jadwalPelajaran->id);
        if ($conflictError) {
            return redirect()->back()->withInput()->with('error', $conflictError);
        }

        $jadwalPelajaran->update([
            'kelas_id'          => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id'           => $request->guru_id,
            'hari'              => $request->hari,
            'jam_mulai'         => $request->jam_mulai,
            'jam_selesai'       => $request->jam_selesai,
            'ruangan'           => $request->ruangan,
        ]);

        return redirect()->route('jadwal-pelajaran.index', ['hari' => $request->hari])
                         ->with('success', 'Jadwal pelajaran hari ' . $request->hari . ' berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JadwalPelajaran $jadwalPelajaran)
    {
        $hari = $jadwalPelajaran->hari;
        $jadwalPelajaran->delete();
        return redirect()->route('jadwal-pelajaran.index', ['hari' => $hari])
                         ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    /**
     * Helper untuk memeriksa bentrokan jadwal Guru, Kelas, dan Ruangan
     */
    private function checkConflict(Request $request, $ignoreId = null)
    {
        $hari = $request->hari;
        $jamMulai = $request->jam_mulai;
        $jamSelesai = $request->jam_selesai;

        $queryOverlap = function($q) use ($hari, $jamMulai, $jamSelesai, $ignoreId) {
            $q->where('hari', $hari)
              ->where('jam_mulai', '<', $jamSelesai)
              ->where('jam_selesai', '>', $jamMulai);
            
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
        };

        // 1. Cek Bentrokan Guru
        $bentrokGuru = JadwalPelajaran::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $request->guru_id)
            ->where($queryOverlap)
            ->first();

        if ($bentrokGuru) {
            $guru = Guru::find($request->guru_id);
            $namaGuru = $guru ? $guru->nama : 'Guru';
            $namaKelas = $bentrokGuru->kelas ? $bentrokGuru->kelas->nama_kelas : 'Kelas lain';
            $jamB = substr($bentrokGuru->jam_mulai, 0, 5) . ' - ' . substr($bentrokGuru->jam_selesai, 0, 5);

            return "Bentrokan Guru: {$namaGuru} sudah memiliki jadwal mengajar di kelas {$namaKelas} pada hari {$hari} (jam {$jamB}).";
        }

        // 2. Cek Bentrokan Kelas
        $bentrokKelas = JadwalPelajaran::with(['guru', 'mataPelajaran'])
            ->where('kelas_id', $request->kelas_id)
            ->where($queryOverlap)
            ->first();

        if ($bentrokKelas) {
            $kelas = Kelas::find($request->kelas_id);
            $namaKelas = $kelas ? $kelas->nama_kelas : 'Kelas';
            $namaMapel = $bentrokKelas->mataPelajaran ? $bentrokKelas->mataPelajaran->nama_mapel : 'Mapel';
            $namaGuruB = $bentrokKelas->guru ? $bentrokKelas->guru->nama : 'Guru';
            $jamB = substr($bentrokKelas->jam_mulai, 0, 5) . ' - ' . substr($bentrokKelas->jam_selesai, 0, 5);

            return "Bentrokan Kelas: Kelas {$namaKelas} sudah memiliki jadwal pelajaran {$namaMapel} (Pengajar: {$namaGuruB}) pada hari {$hari} (jam {$jamB}).";
        }

        // 3. Cek Bentrokan Ruangan (jika diisi)
        if ($request->filled('ruangan')) {
            $bentrokRuangan = JadwalPelajaran::with(['kelas'])
                ->where('ruangan', $request->ruangan)
                ->where($queryOverlap)
                ->first();

            if ($bentrokRuangan) {
                $namaKelasB = $bentrokRuangan->kelas ? $bentrokRuangan->kelas->nama_kelas : 'Kelas lain';
                $jamB = substr($bentrokRuangan->jam_mulai, 0, 5) . ' - ' . substr($bentrokRuangan->jam_selesai, 0, 5);

                return "Bentrokan Ruangan: Ruangan \"{$request->ruangan}\" sudah digunakan oleh kelas {$namaKelasB} pada hari {$hari} (jam {$jamB}).";
            }
        }

        return null;
    }
}
