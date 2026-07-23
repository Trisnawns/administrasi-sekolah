<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::firstOrCreate([], [
            'nama_sekolah'        => 'SMA Administrasi Sekolah',
            'alamat_sekolah'      => 'Jl. Pendidikan No. 123, Kota Administrasi',
            'tahun_ajaran_aktif'  => '2026/2027',
            'semester_aktif'      => 'Ganjil',
        ]);

        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_sekolah'        => 'required|string|max:255',
            'alamat_sekolah'      => 'nullable|string',
            'no_telp_sekolah'     => 'nullable|string|max:50',
            'email_sekolah'       => 'nullable|email|max:100',
            'nama_kepala_sekolah' => 'nullable|string|max:100',
            'nip_kepala_sekolah'  => 'nullable|string|max:50',
            'tahun_ajaran_aktif'  => 'required|string|max:20',
            'semester_aktif'      => 'required|in:Ganjil,Genap',
        ]);

        $pengaturan = Pengaturan::first();
        if ($pengaturan) {
            $pengaturan->update($request->all());
        } else {
            Pengaturan::create($request->all());
        }

        return redirect()->back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
