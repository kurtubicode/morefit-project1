<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalRuangan extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_jadwal_ruangan';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_pelanggan',
        'id_user',
        'tgl_sewa',
        'waktu_mulai',
        'waktu_selesai',
        'status',
    ];

    /**
     * Relasi belongsTo (satu JadwalRuangan dimiliki oleh satu Pelanggan)
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Relasi belongsTo (satu JadwalRuangan dicatat oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}