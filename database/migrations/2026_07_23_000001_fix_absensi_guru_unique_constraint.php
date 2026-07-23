<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus constraint unik lama (guru_id, tanggal) agar guru bisa presensi selfie di beberapa mapel dalam 1 hari
        try {
            DB::statement("ALTER TABLE absensi_guru DROP FOREIGN KEY absensi_guru_guru_id_foreign");
        } catch (\Throwable $e) {}

        try {
            DB::statement("ALTER TABLE absensi_guru DROP INDEX absensi_guru_guru_id_tanggal_unique");
        } catch (\Throwable $e) {}

        try {
            DB::statement("ALTER TABLE absensi_guru ADD CONSTRAINT absensi_guru_guru_id_foreign FOREIGN KEY (guru_id) REFERENCES gurus(id) ON DELETE CASCADE");
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        //
    }
};
