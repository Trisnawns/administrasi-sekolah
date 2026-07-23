<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'mata_pelajarans';

    //kolom yang bisa diisi
    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'status',
    ];

    //mapel punya banyak jadwal pelajaran
    public function jadwalPelajarans()
    {
       return $this->hasMany(JadwalPelajaran::class);
    }
}
