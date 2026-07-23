<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_murid', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwal_pelajarans')->onDelete('cascade');
            $table->foreignId('murid_id')->constrained('murids')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha'])->default('alpha');
            $table->foreignId('dicatat_oleh')->nullable()->constrained('gurus')->onDelete('set null');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Satu murid hanya punya 1 record absensi per jadwal per tanggal
            $table->unique(['jadwal_id', 'murid_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_murid');
    }
};
