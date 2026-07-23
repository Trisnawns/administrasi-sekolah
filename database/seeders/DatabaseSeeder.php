<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;
use App\Models\Murid;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\AbsensiGuru;
use App\Models\AbsensiMurid;
use App\Models\IzinMurid;
use App\Models\IzinGuru;
use App\Models\Notifikasi;
use App\Models\Pengaturan;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Inisialisasi Role
        $roleAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $roleGuru  = Role::firstOrCreate(['name' => 'guru', 'guard_name' => 'web']);
        $roleMurid = Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);

        // 2. Akun Super Admin
        $adminUsers = [
            ['name' => 'Super Admin', 'email' => 'adminsekolah@gmail.com'],
            ['name' => 'Admin Utama',   'email' => 'admin@gmail.com'],
        ];

        foreach ($adminUsers as $a) {
            $u = User::firstOrCreate(['email' => $a['email']], [
                'name'     => $a['name'],
                'password' => Hash::make('password'),
            ]);
            $u->assignRole('super_admin');
        }

        // 3. Data Guru
        $gurusData = [
            ['name' => 'Budi Santoso, M.Kom',   'email' => 'budi@gmail.com',    'nip' => '199203152015011002', 'jk' => 'L'],
            ['name' => 'Sari Dewi, S.Pd',       'email' => 'sari@gmail.com',    'nip' => '199507222018012003', 'jk' => 'P'],
            ['name' => 'Ahmad Hidayat, S.T',    'email' => 'ahmad.g@gmail.com', 'nip' => '198811042012011004', 'jk' => 'L'],
            ['name' => 'Nurul Aini, S.Pd',      'email' => 'nurul@gmail.com',   'nip' => '199304122019012005', 'jk' => 'P'],
            ['name' => 'Bambang Priyanto, M.T', 'email' => 'bambang@gmail.com', 'nip' => '198501192010011006', 'jk' => 'L'],
        ];

        $gurus = [];
        foreach ($gurusData as $d) {
            $u = User::firstOrCreate(['email' => $d['email']], [
                'name'     => $d['name'],
                'password' => Hash::make('password'),
            ]);
            $u->assignRole('guru');

            $g = Guru::firstOrCreate(['user_id' => $u->id], [
                'nip'           => $d['nip'],
                'nama'          => $d['name'],
                'jenis_kelamin' => $d['jk'],
                'is_admin'      => 0,
                'status'        => 'aktif',
            ]);
            $gurus[$d['email']] = $g;
        }

        // 4. Data Kelas (Wali Kelas)
        $kelas1 = Kelas::firstOrCreate(['nama_kelas' => 'X RPL 1'], [
            'tingkat'       => '10',
            'tahun_ajaran'  => '2026/2027',
            'wali_kelas_id' => $gurus['budi@gmail.com']->id,
        ]);

        $kelas2 = Kelas::firstOrCreate(['nama_kelas' => 'X RPL 2'], [
            'tingkat'       => '10',
            'tahun_ajaran'  => '2026/2027',
            'wali_kelas_id' => $gurus['sari@gmail.com']->id,
        ]);

        $kelas3 = Kelas::firstOrCreate(['nama_kelas' => 'XI RPL 1'], [
            'tingkat'       => '11',
            'tahun_ajaran'  => '2026/2027',
            'wali_kelas_id' => $gurus['ahmad.g@gmail.com']->id,
        ]);

        $kelas4 = Kelas::firstOrCreate(['nama_kelas' => 'XI RPL 2'], [
            'tingkat'       => '11',
            'tahun_ajaran'  => '2026/2027',
            'wali_kelas_id' => $gurus['nurul@gmail.com']->id,
        ]);

        // 5. Data Murid
        $muridsData = [
            ['name' => 'Ahmad Fauzi',       'email' => 'ahmad@gmail.com',       'nis' => '2024001', 'jk' => 'L', 'kelas_id' => $kelas1->id],
            ['name' => 'Citra Lestari',     'email' => 'citra@gmail.com',     'nis' => '2024002', 'jk' => 'P', 'kelas_id' => $kelas1->id],
            ['name' => 'Doni Saputra',      'email' => 'doni@gmail.com',      'nis' => '2024003', 'jk' => 'L', 'kelas_id' => $kelas1->id],
            ['name' => 'Eka Prasetya',      'email' => 'eka@gmail.com',       'nis' => '2024004', 'jk' => 'L', 'kelas_id' => $kelas2->id],
            ['name' => 'Fiona Putri',       'email' => 'fiona@gmail.com',     'nis' => '2024005', 'jk' => 'P', 'kelas_id' => $kelas2->id],
            ['name' => 'Gilang Ramadhan',   'email' => 'gilang@gmail.com',    'nis' => '2024006', 'jk' => 'L', 'kelas_id' => $kelas3->id],
            ['name' => 'Hana Nabila',       'email' => 'hana@gmail.com',      'nis' => '2024007', 'jk' => 'P', 'kelas_id' => $kelas3->id],
            ['name' => 'Indra Wijaya',      'email' => 'indra@gmail.com',     'nis' => '2024008', 'jk' => 'L', 'kelas_id' => $kelas3->id],
            ['name' => 'Joko Susilo',       'email' => 'joko@gmail.com',      'nis' => '2024009', 'jk' => 'L', 'kelas_id' => $kelas4->id],
            ['name' => 'Maulana Riski',     'email' => 'maulana@gmail.com',   'nis' => '2024010', 'jk' => 'L', 'kelas_id' => $kelas4->id],
        ];

        $murids = [];
        foreach ($muridsData as $m) {
            $u = User::firstOrCreate(['email' => $m['email']], [
                'name'     => $m['name'],
                'password' => Hash::make('password'),
            ]);
            $u->assignRole('murid');

            $mObj = Murid::firstOrCreate(['user_id' => $u->id], [
                'nis'           => $m['nis'],
                'nama'          => $m['name'],
                'jenis_kelamin' => $m['jk'],
                'kelas_id'      => $m['kelas_id'],
                'tahun_masuk'   => 2024,
                'status'        => 'aktif',
            ]);
            $murids[$m['email']] = $mObj;
        }

        // 6. Data Mata Pelajaran
        $mapel1 = MataPelajaran::firstOrCreate(['kode_mapel' => 'MAPEL01'], ['nama_mapel' => 'Pemrograman Web']);
        $mapel2 = MataPelajaran::firstOrCreate(['kode_mapel' => 'MAPEL02'], ['nama_mapel' => 'Basis Data']);
        $mapel3 = MataPelajaran::firstOrCreate(['kode_mapel' => 'MAPEL03'], ['nama_mapel' => 'PBO (Pemrograman Berorientasi Objek)']);
        $mapel4 = MataPelajaran::firstOrCreate(['kode_mapel' => 'MAPEL04'], ['nama_mapel' => 'Matematika']);
        $mapel5 = MataPelajaran::firstOrCreate(['kode_mapel' => 'MAPEL05'], ['nama_mapel' => 'Bahasa Inggris']);

        // 7. Assign Guru ke Mapel & Kelas
        $gurus['budi@gmail.com']->mataPelajarans()->syncWithoutDetaching([$mapel1->id => ['kelas_id' => $kelas1->id, 'tahun_ajaran' => '2026/2027']]);
        $gurus['budi@gmail.com']->mataPelajarans()->syncWithoutDetaching([$mapel2->id => ['kelas_id' => $kelas1->id, 'tahun_ajaran' => '2026/2027']]);
        $gurus['sari@gmail.com']->mataPelajarans()->syncWithoutDetaching([$mapel3->id => ['kelas_id' => $kelas1->id, 'tahun_ajaran' => '2026/2027']]);
        $gurus['ahmad.g@gmail.com']->mataPelajarans()->syncWithoutDetaching([$mapel4->id => ['kelas_id' => $kelas3->id, 'tahun_ajaran' => '2026/2027']]);
        $gurus['nurul@gmail.com']->mataPelajarans()->syncWithoutDetaching([$mapel5->id => ['kelas_id' => $kelas3->id, 'tahun_ajaran' => '2026/2027']]);

        // 8. Jadwal Pelajaran (Setiap Hari Ada Jadwal Lengkap)
        $jadwalList = [
            // Kelas X RPL 1
            ['hari' => 'Senin',   'jam_m' => '08:00', 'jam_s' => '09:30', 'guru' => $gurus['budi@gmail.com']->id, 'mapel' => $mapel1->id, 'kelas' => $kelas1->id],
            ['hari' => 'Selasa',  'jam_m' => '08:00', 'jam_s' => '09:30', 'guru' => $gurus['budi@gmail.com']->id, 'mapel' => $mapel2->id, 'kelas' => $kelas1->id],
            ['hari' => 'Rabu',    'jam_m' => '08:00', 'jam_s' => '09:30', 'guru' => $gurus['budi@gmail.com']->id, 'mapel' => $mapel1->id, 'kelas' => $kelas1->id],
            ['hari' => 'Rabu',    'jam_m' => '10:00', 'jam_s' => '11:30', 'guru' => $gurus['sari@gmail.com']->id, 'mapel' => $mapel3->id, 'kelas' => $kelas1->id],
            ['hari' => 'Kamis',   'jam_m' => '08:00', 'jam_s' => '09:30', 'guru' => $gurus['sari@gmail.com']->id, 'mapel' => $mapel3->id, 'kelas' => $kelas1->id],
            ['hari' => 'Jumat',   'jam_m' => '08:00', 'jam_s' => '09:30', 'guru' => $gurus['budi@gmail.com']->id, 'mapel' => $mapel2->id, 'kelas' => $kelas1->id],

            // Kelas XI RPL 1
            ['hari' => 'Rabu',    'jam_m' => '08:00', 'jam_s' => '09:30', 'guru' => $gurus['ahmad.g@gmail.com']->id, 'mapel' => $mapel4->id, 'kelas' => $kelas3->id],
            ['hari' => 'Rabu',    'jam_m' => '10:00', 'jam_s' => '11:30', 'guru' => $gurus['nurul@gmail.com']->id, 'mapel' => $mapel5->id, 'kelas' => $kelas3->id],
        ];

        foreach ($jadwalList as $j) {
            JadwalPelajaran::firstOrCreate([
                'hari'              => $j['hari'],
                'jam_mulai'         => $j['jam_m'],
                'jam_selesai'       => $j['jam_s'],
                'guru_id'           => $j['guru'],
                'mata_pelajaran_id' => $j['mapel'],
                'kelas_id'          => $j['kelas'],
            ]);
        }

        // 9. Pengaturan Sistem Sekolah
        Pengaturan::updateOrCreate(['id' => 1], [
            'nama_sekolah'        => 'SMA Administrasi Sekolah',
            'alamat_sekolah'      => 'Jl. Pendidikan No. 123, Kota Administrasi',
            'no_telp_sekolah'     => '(021) 555-0199',
            'email_sekolah'       => 'info@sekolah.sch.id',
            'nama_kepala_sekolah' => 'Dr. H. Ahmad Dahlan, M.Pd',
            'nip_kepala_sekolah'  => '19750812 200003 1 001',
            'tahun_ajaran_aktif'  => '2026/2027',
            'semester_aktif'      => 'Ganjil',
        ]);
    }
}
