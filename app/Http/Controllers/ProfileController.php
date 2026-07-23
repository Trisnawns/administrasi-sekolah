<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        if ($user->guru) {
            $user->guru->update(['nama' => $request->name]);
        } elseif ($user->murid) {
            $user->murid->update(['nama' => $request->name]);
        }

        return redirect()->back()->with('success', 'Data profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'min:6', 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function updatePhoto(Request $request)
    {
        // Filter ketat: .svg DILARANG, hanya JPEG, PNG, JPG, WEBP yang diperbolehkan
        $request->validate([
            'foto' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:10240',
            ],
        ], [
            'foto.mimes' => 'Format file tidak didukung! Hanya diperbolehkan upload gambar bertipe JPG, JPEG, PNG, atau WEBP (File SVG dilarang).',
            'foto.image' => 'File yang diupload harus berupa gambar.',
            'foto.max'   => 'Ukuran foto maksimal 10MB.',
        ]);

        $user = auth()->user();
        $path = $request->file('foto')->store('foto-profil', 'public');

        if ($user->guru) {
            if ($user->guru->foto) {
                Storage::disk('public')->delete($user->guru->foto);
            }
            $user->guru->update(['foto' => $path]);
        } elseif ($user->murid) {
            if ($user->murid->foto) {
                Storage::disk('public')->delete($user->murid->foto);
            }
            $user->murid->update(['foto' => $path]);
        }

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
