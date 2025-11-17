<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_pelanggan';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_user',
        'tgl_bergabung',
        'tgl_selesai_paket',
        'bb',
        'tb',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tgl_bergabung' => 'datetime',
        'tgl_selesai_paket' => 'datetime',
    ];

    /**
     * Relasi belongsTo (satu Pelanggan dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi hasMany (satu Pelanggan punya banyak JadwalPt)
     */
    public function jadwalPt()
    {
        return $this->hasMany(JadwalPt::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Relasi hasMany (satu Pelanggan punya banyak JadwalRuangan)
     */
    public function jadwalRuangan()
    {
        return $this->hasMany(JadwalRuangan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Relasi hasMany (satu Pelanggan punya banyak RiwayatLatihan)
     */
    public function riwayatLatihan()
    {
        return $this->hasMany(RiwayatLatihan::class, 'id_pelanggan', 'id_pelanggan');
    }
}