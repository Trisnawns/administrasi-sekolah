<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IzinGuru extends Model
{
    use HasFactory;

    protected $table = 'izin_guru';

    protected $fillable = [
        'guru_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis',
        'keterangan',
        'foto_bukti',
        'status',
        'diproses_oleh',
        'diproses_at',
        'catatan_admin',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
