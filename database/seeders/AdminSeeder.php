<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'adminsekolah@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('super_admin');

        Guru::create([
            'user_id' => $user->id,
            'nip' => '199001012020011001',
            'nama' => 'Super Admin',
            'jenis_kelamin' => 'L',
            'is_admin' => 1,
            'status' => 'aktif',
        ]);
    }
}
