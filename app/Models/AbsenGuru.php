<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsenGuru extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'absensi_gurus';

    //kolom yang bisa diisi
    protected $fillable = [
        'guru_id',
        'tanggal',
        'status',
        'jam_checkin',
        'foto_selfie',
    ];

    //absensi milik satu guru
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
