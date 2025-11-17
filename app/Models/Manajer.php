<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manajer extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_manager';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_user',
    ];

    /**
     * Relasi belongsTo (satu Manajer dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi hasMany (satu Manajer bisa membuat banyak Laporan)
     */
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_manager', 'id_manager');
    }
}