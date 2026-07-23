<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IzinMurid extends Model
{
    use HasFactory;

    protected $table = 'izin_murid';

    protected $fillable = [
        'murid_id',
        'jadwal_id',
        'tanggal',
        'jenis',
        'keterangan',
        'foto_bukti',
        'status',
        'diproses_oleh',
        'diproses_at',
        'catatan_guru',
    ];

    public function murid()
    {
        return $this->belongsTo(Murid::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'diproses_oleh');
    }
}
