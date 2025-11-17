<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'id_pelanggan',
        'waktu_kunjungan',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'waktu_kunjungan' => 'datetime',
    ];

    /**
     * Relasi ke Pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}