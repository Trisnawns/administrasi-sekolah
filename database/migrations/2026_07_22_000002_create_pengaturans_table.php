<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->default('SMA Administrasi Sekolah');
            $table->text('alamat_sekolah')->nullable();
            $table->string('no_telp_sekolah')->nullable();
            $table->string('email_sekolah')->nullable();
            $table->string('nama_kepala_sekolah')->nullable();
            $table->string('nip_kepala_sekolah')->nullable();
            $table->string('tahun_ajaran_aktif')->default('2026/2027');
            $table->enum('semester_aktif', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->timestamps();
        });

        // Insert 1 default settings record
        DB::table('pengaturans')->insert([
            'nama_sekolah'         => 'SMA Administrasi Sekolah',
            'alamat_sekolah'       => 'Jl. Pendidikan No. 123, Kota Administrasi',
            'no_telp_sekolah'      => '(021) 555-0199',
            'email_sekolah'        => 'info@sekolah.sch.id',
            'nama_kepala_sekolah'  => 'Dr. H. Ahmad Dahlan, M.Pd',
            'nip_kepala_sekolah'   => '19750812 200003 1 001',
            'tahun_ajaran_aktif'   => '2026/2027',
            'semester_aktif'       => 'Ganjil',
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};
