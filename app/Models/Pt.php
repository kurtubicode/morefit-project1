<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pt extends Model
{
    use HasFactory;
    
    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_pt';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_user',
    ];

    /**
     * Relasi belongsTo (satu PT dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi hasMany (satu PT punya banyak JadwalPt)
     */
    public function jadwalPt()
    {
        return $this->hasMany(JadwalPt::class, 'id_pt', 'id_pt');
    }

    /**
     * Relasi hasMany (satu PT punya banyak RiwayatLatihan)
     */
    public function riwayatLatihan()
    {
        return $this->hasMany(RiwayatLatihan::class, 'id_pt', 'id_pt');
    }
}