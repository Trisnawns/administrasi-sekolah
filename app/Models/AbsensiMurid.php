<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiMurid extends Model
{
    use HasFactory;

    protected $table = 'absensi_murid';

    protected $fillable = [
        'jadwal_id',
        'murid_id',
        'tanggal',
        'status',
        'dicatat_oleh',
        'keterangan',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_id');
    }

    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'dicatat_oleh');
    }
}
