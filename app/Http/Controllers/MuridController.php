<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource sorted by NIS ascending.
     */
    public function index()
    {
        $murids = Murid::with(['user', 'kelas'])
            ->orderByRaw('CAST(nis AS UNSIGNED) ASC')
            ->orderBy('nis', 'asc')
            ->paginate(10);

        return view('murid.index', compact('murids'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        return view('murid.create', compact('kelases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'nis'           => 'nullable|string|unique:murids,nis',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id'      => 'required|exists:kelas,id',
            'no_telp'       => 'nullable|string|max:20',
            'nama_wali'     => 'nullable|string|max:100',
            'no_telp_wali'  => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'tahun_masuk'   => 'nullable|string|max:10',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto.mimes' => 'Upload Ditolak: Format file tidak didukung! Pastikan menggunakan JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        // Buat akun user
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('murid');

        // Upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-murid', 'public');
        }

        // Buat data murid
        Murid::create([
            'user_id'       => $user->id,
            'nama'          => $request->nama,
            'nis'           => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas_id'      => $request->kelas_id,
            'no_telp'       => $request->no_telp,
            'nama_wali'     => $request->nama_wali,
            'no_telp_wali'  => $request->no_telp_wali,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tahun_masuk'   => $request->tahun_masuk ?? date('Y'),
            'foto'          => $fotoPath,
            'status'        => 'aktif',
        ]);

        return redirect()->route('murid.index')
                         ->with('success', 'Data murid berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Murid $murid)
    {
        $murid->load(['user', 'kelas']);
        return view('murid.show', compact('murid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Murid $murid)
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        return view('murid.edit', compact('murid', 'kelases'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Murid $murid)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $murid->user_id,
            'nis'           => 'nullable|string|unique:murids,nis,' . $murid->id,
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id'      => 'required|exists:kelas,id',
            'no_telp'       => 'nullable|string|max:20',
            'nama_wali'     => 'nullable|string|max:100',
            'no_telp_wali'  => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'tahun_masuk'   => 'nullable|string|max:10',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto.mimes' => 'Upload Ditolak: Format file tidak didukung! Pastikan menggunakan JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max'   => 'Ukuran foto maksimal 2MB.',
        ]);

        // Update user
        $murid->user->update([
            'name'  => $request->nama,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $murid->user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        // Upload foto baru
        $fotoPath = $murid->foto;
        if ($request->hasFile('foto')) {
            if ($murid->foto) {
                Storage::disk('public')->delete($murid->foto);
            }
            $fotoPath = $request->file('foto')->store('foto-murid', 'public');
        }

        // Update data murid
        $murid->update([
            'nama'          => $request->nama,
            'nis'           => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas_id'      => $request->kelas_id,
            'no_telp'       => $request->no_telp,
            'nama_wali'     => $request->nama_wali,
            'no_telp_wali'  => $request->no_telp_wali,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tahun_masuk'   => $request->tahun_masuk,
            'foto'          => $fotoPath,
        ]);

        return redirect()->route('murid.index')
                         ->with('success', 'Data murid berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Murid $murid)
    {
        if ($murid->foto) {
            Storage::disk('public')->delete($murid->foto);
        }

        // Hapus user terkait (akan menghapus murid via cascade)
        $murid->user->delete();

        return redirect()->route('murid.index')
                         ->with('success', 'Data murid berhasil dihapus.');
    }
}
