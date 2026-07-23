<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum status pada tabel absensi_murid & absensi_guru agar menerima kata 'alpa' maupun 'alpha'
        DB::statement("ALTER TABLE absensi_murid MODIFY COLUMN status ENUM('hadir', 'terlambat', 'izin', 'sakit', 'alpa', 'alpha') NOT NULL DEFAULT 'alpa'");
        DB::statement("ALTER TABLE absensi_guru MODIFY COLUMN status ENUM('hadir', 'terlambat', 'izin', 'sakit', 'alpa', 'alpha', 'cuti', 'tugas_luar') NOT NULL DEFAULT 'alpa'");
    }

    public function down(): void
    {
        //
    }
};
