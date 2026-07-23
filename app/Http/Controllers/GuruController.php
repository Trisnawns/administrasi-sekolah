<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with('user')
            ->orderByRaw('CAST(nip AS UNSIGNED) ASC')
            ->orderBy('nip', 'asc')
            ->paginate(10);

        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'nip'           => 'nullable|string|unique:gurus,nip',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp'       => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'is_admin'      => 'nullable|boolean',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto.mimes' => 'Upload Ditolak: Format file tidak didukung! Pastikan menggunakan JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('guru');

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-guru', 'public');
        }

        Guru::create([
            'user_id'       => $user->id,
            'nama'          => $request->nama,
            'nip'           => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp'       => $request->no_telp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'is_admin'      => $request->is_admin ? 1 : 0,
            'foto'          => $fotoPath,
            'status'        => 'aktif',
        ]);

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        $guru->load(['user', 'mataPelajarans']);
        $mapels = \App\Models\MataPelajaran::where('status', 'aktif')->orderBy('nama_mapel')->get();
        $kelases = \App\Models\Kelas::orderBy('nama_kelas')->get();

        return view('guru.show', compact('guru', 'mapels', 'kelases'));
    }

    public function assignMapel(Request $request, Guru $guru)
    {
        $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'kelas_id'          => 'required|exists:kelas,id',
            'tahun_ajaran'      => 'nullable|string|max:10',
        ]);

        $tahunAjaran = $request->tahun_ajaran ?? date('Y') . '/' . (date('Y') + 1);

        $guru->mataPelajarans()->attach($request->mata_pelajaran_id, [
            'kelas_id'     => $request->kelas_id,
            'tahun_ajaran' => $tahunAjaran,
        ]);

        return redirect()->back()->with('success', 'Mata pelajaran & kelas berhasil di-assign ke guru ini.');
    }

    public function removeMapel(Guru $guru, $mapelId, $kelasId)
    {
        DB::table('guru_mata_pelajaran')
            ->where('guru_id', $guru->id)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('kelas_id', $kelasId)
            ->delete();

        return redirect()->back()->with('success', 'Assign mata pelajaran berhasil dihapus.');
    }

    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $guru->user_id,
            'nip'           => 'nullable|string|unique:gurus,nip,' . $guru->id,
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp'       => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'is_admin'      => 'nullable|boolean',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto.mimes' => 'Upload Ditolak: Format file tidak didukung! Pastikan menggunakan JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        $guru->user->update([
            'name'  => $request->nama,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $guru->user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $fotoPath = $guru->foto;
        if ($request->hasFile('foto')) {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $fotoPath = $request->file('foto')->store('foto-guru', 'public');
        }

        $guru->update([
            'nama'          => $request->nama,
            'nip'           => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp'       => $request->no_telp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'is_admin'      => $request->is_admin ? 1 : 0,
            'foto'          => $fotoPath,
        ]);

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }

        $guru->user->delete();

        return redirect()->route('guru.index')
                         ->with('success', 'Data guru berhasil dihapus.');
    }
}
