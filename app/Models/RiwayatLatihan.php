<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatLatihan extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_riwayat';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_pt',
        'id_pelanggan',
        'tgl_latihan',
        'catatan_pt',
        'catatan_pelanggan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tgl_latihan' => 'datetime',
    ];
    
    /**
     * Relasi belongsTo (satu RiwayatLatihan milik satu Pt)
     */
    public function pt()
    {
        return $this->belongsTo(Pt::class, 'id_pt', 'id_pt');
    }

    /**
     * Relasi belongsTo (satu RiwayatLatihan milik satu Pelanggan)
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}