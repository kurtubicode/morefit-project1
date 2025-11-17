<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPt extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_jadwal_pt';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_pt',
        'id_pelanggan',
        'waktu',
        'status',
    ];

    /**
     * Relasi belongsTo (satu JadwalPt dimiliki oleh satu Pt)
     */
    public function pt()
    {
        return $this->belongsTo(Pt::class, 'id_pt', 'id_pt');
    }

    /**
     * Relasi belongsTo (satu JadwalPt dimiliki oleh satu Pelanggan)
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}