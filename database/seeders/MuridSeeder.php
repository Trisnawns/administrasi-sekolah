<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Murid;

class MuridSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $muridData = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@gmail.com',
                'nis' => '2024001',
            ],
            [
                'name' => 'Citra Lestari',
                'email' => 'citra@gmail.com',
                'nis' => '2024002',
            ],
            [
                'name' => 'Doni Saputra',
                'email' => 'doni@gmail.com',
                'nis' => '2024003',
            ],
        ];

        foreach ($muridData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
            ]);

            $user->assignRole('murid');

            Murid::create([
                'user_id' => $user->id,
                'nis' => $data['nis'],
                'nama' => $data['name'],
                'jenis_kelamin' => 'L',
                'tahun_masuk' => 2024,
                'status' => 'aktif',
            ]);
        }
    }
}
