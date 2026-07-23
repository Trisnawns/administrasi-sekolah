<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'jadwal_pelajarans';

    //kolom yang bisa diisi
    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'guru_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
    ];

    //jadwal milik satu kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    //jadwal milik satu mata pelajaran
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    //jadwal milik satu guru
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    //jadwal punya banyak absensi murid
    public function absensiMurid()
    {
        return $this->hasMany(AbsensiMurid::class, 'jadwal_id');
    }
}
