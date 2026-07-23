<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guruData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'nip' => '199203152015011002',
                'jk' => 'L',
            ],
            [
                'name' => 'Sari Dewi',
                'email' => 'sari@gmail.com',
                'nip' => '199507222018012003',
                'jk' => 'P',
            ],
        ];

        foreach ($guruData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
            ]);

            $user->assignRole('guru');

            Guru::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'nama' => $data['name'],
                'jenis_kelamin' => $data['jk'],
                'is_admin' => 0,
                'status' => 'aktif',
            ]);
        }
    }
}
