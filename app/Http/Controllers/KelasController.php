<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::with('waliKelas')->latest()->paginate(10);
        return view('kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gurus = Guru::with('kelas')->where('status', 'aktif')->orderBy('nama')->get();
        return view('kelas.create', compact('gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas'    => 'required|string|max:50',
            'tingkat'       => 'required|in:10,11,12',
            'tahun_ajaran'  => 'required|string|max:20',
            'wali_kelas_id' => [
                'nullable',
                'exists:gurus,id',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $kelasAda = Kelas::where('wali_kelas_id', $value)->first();
                        if ($kelasAda) {
                            $fail('Guru ini sudah menjadi Wali Kelas di ' . $kelasAda->nama_kelas . '. 1 guru hanya dapat menjadi wali kelas untuk 1 kelas.');
                        }
                    }
                }
            ],
        ]);

        Kelas::create($request->only([
            'nama_kelas', 'tingkat', 'tahun_ajaran', 'wali_kelas_id'
        ]));

        return redirect()->route('kelas.index')
                         ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kelas $kelas)
    {
        $kelas->load(['waliKelas', 'murids']);
        
        // Ambil daftar mapel yang aktif
        $mapels = \App\Models\MataPelajaran::where('status', 'aktif')->orderBy('nama_mapel')->get();

        // Ambil mapel yang sudah di-assign ke kelas ini (via murid_mata_pelajaran)
        $assignedMapelIds = \DB::table('murid_mata_pelajaran')
                            ->where('kelas_id', $kelas->id)
                            ->pluck('mata_pelajaran_id')
                            ->unique()
                            ->toArray();

        $assignedMapels = \App\Models\MataPelajaran::whereIn('id', $assignedMapelIds)->get();

        return view('kelas.show', compact('kelas', 'mapels', 'assignedMapels'));
    }

    public function assignMapel(Request $request, Kelas $kelas)
    {
        $request->validate([
            'mata_pelajaran_ids' => 'required|array',
            'mata_pelajaran_ids.*' => 'exists:mata_pelajarans,id',
        ]);

        $murids = $kelas->murids;

        if ($murids->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada murid di kelas ini untuk di-assign mapel.');
        }

        $tahunAjaran = $kelas->tahun_ajaran ?? date('Y') . '/' . (date('Y') + 1);

        foreach ($request->mata_pelajaran_ids as $mapelId) {
            foreach ($murids as $murid) {
                \DB::table('murid_mata_pelajaran')->updateOrInsert(
                    [
                        'murid_id'          => $murid->id,
                        'mata_pelajaran_id' => $mapelId,
                        'kelas_id'          => $kelas->id,
                    ],
                    [
                        'tahun_ajaran' => $tahunAjaran,
                        'updated_at'   => now(),
                        'created_at'   => now(),
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Mata pelajaran berhasil di-assign ke seluruh murid di kelas ini.');
    }

    public function removeMapel(Kelas $kelas, $mapelId)
    {
        \DB::table('murid_mata_pelajaran')
            ->where('kelas_id', $kelas->id)
            ->where('mata_pelajaran_id', $mapelId)
            ->delete();

        return redirect()->back()->with('success', 'Mata pelajaran berhasil dihapus dari kelas ini.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kelas $kelas)
    {
        $gurus = Guru::with('kelas')->where('status', 'aktif')->orderBy('nama')->get();
        return view('kelas.edit', compact('kelas', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas'    => 'required|string|max:50',
            'tingkat'       => 'required|in:10,11,12',
            'tahun_ajaran'  => 'required|string|max:20',
            'wali_kelas_id' => [
                'nullable',
                'exists:gurus,id',
                function ($attribute, $value, $fail) use ($kelas) {
                    if ($value) {
                        $kelasAda = Kelas::where('wali_kelas_id', $value)
                                         ->where('id', '!=', $kelas->id)
                                         ->first();
                        if ($kelasAda) {
                            $fail('Guru ini sudah menjadi Wali Kelas di ' . $kelasAda->nama_kelas . '. 1 guru hanya dapat menjadi wali kelas untuk 1 kelas.');
                        }
                    }
                }
            ],
        ]);

        $kelas->update($request->only([
            'nama_kelas', 'tingkat', 'tahun_ajaran', 'wali_kelas_id'
        ]));

        return redirect()->route('kelas.index')
                         ->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->route('kelas.index')
                         ->with('success', 'Data kelas berhasil dihapus.');
    }
}
