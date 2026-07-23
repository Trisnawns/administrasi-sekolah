<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izin_murid', function (Blueprint $table) {
            $table->id();
            $table->foreignId('murid_id')->constrained('murids')->onDelete('cascade');
            $table->foreignId('jadwal_id')->constrained('jadwal_pelajarans')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('jenis', ['izin', 'sakit']);
            $table->text('keterangan');
            $table->string('foto_bukti');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->foreignId('diproses_oleh')->nullable()->constrained('gurus')->onDelete('set null');
            $table->datetime('diproses_at')->nullable();
            $table->text('catatan_guru')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin_murid');
    }
};
