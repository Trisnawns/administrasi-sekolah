<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'kelas';

    //kolom yang bisa diisi
    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'tahun_ajaran',
        'wali_kelas_id',
    ];

    //kelas punya satu wali kelas (guru)
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    //kelas punya banyak murid
    public function murids()
    {
        return $this->hasMany(Murid::class);
    }

    //kelas punya banyak jadwal pelajaran
    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class);      
    }
}
