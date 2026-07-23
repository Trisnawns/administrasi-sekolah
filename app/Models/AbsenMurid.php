<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsenMurid extends Model
{
    use HasFactory;

    //nama tabel
    protected $table = 'absensi_murids';

    //kolom yang bisa diisi
    protected $fillable = [
        'jadwal_id',
        'murid_id',
        'tanggal',
        'status',
        'dicatat_oleh',
        'keterangan',
    ];

    //absensi milik satu jadwal
    public function jadwal()
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_id');
    }

    //absensi milik satu murid
    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }

    //absensi dicatat oleh satu guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'dicatat_oleh');
    }
}
