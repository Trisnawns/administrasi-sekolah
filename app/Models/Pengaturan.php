<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturans';

    protected $fillable = [
        'nama_sekolah',
        'alamat_sekolah',
        'no_telp_sekolah',
        'email_sekolah',
        'nama_kepala_sekolah',
        'nip_kepala_sekolah',
        'tahun_ajaran_aktif',
        'semester_aktif',
    ];
}
