<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan opsi 'cuti' ke dalam ENUM kolom jenis pada tabel izin_guru dan buat foto_bukti bersifat opsional (nullable)
        DB::statement("ALTER TABLE izin_guru MODIFY COLUMN jenis ENUM('izin', 'sakit', 'cuti', 'tugas_luar') NOT NULL");
        DB::statement("ALTER TABLE izin_guru MODIFY COLUMN foto_bukti VARCHAR(255) NULL");
    }

    public function down(): void
    {
        //
    }
};
