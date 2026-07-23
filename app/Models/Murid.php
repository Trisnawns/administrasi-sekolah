<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'murids';

    //kolom yang bisa diisi
    protected $fillable = [
        'user_id',
        'nis',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telp',
        'nama_wali',
        'no_telp_wali',
        'foto',
        'kelas_id',
        'tahun_masuk',
        'status',
    ];

    //murid milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //murid milik satu kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    //murid punya banyak absensi
    public function absensiMurid()
    {
        return $this->hasMany(AbsensiMurid::class);

    }

    //murid punya banyak pengajuan izin
    public function izinMurid()
    {
        return $this->hasMany(IzinMurid::class);
    }
}
