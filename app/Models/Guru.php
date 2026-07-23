<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'gurus';

    //kolom yang bisa diisi
    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telp',
        'foto',
        'is_admin',
        'status',
    ];

    //relasi ke tabel lain
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    public function absensiGuru()
    {
        return $this->hasMany(AbsensiGuru::class);
    }

    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class, 'guru_mata_pelajaran')
                    ->withPivot('kelas_id', 'tahun_ajaran')
                    ->withTimestamps();
    }
}
