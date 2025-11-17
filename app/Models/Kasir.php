<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kasir extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_kasir';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_user',
    ];

    /**
     * Relasi belongsTo (satu Kasir dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi hasMany (satu Kasir bisa membuat banyak LogPaket)
     */
    public function logPaket()
    {
        return $this->hasMany(LogPaket::class, 'id_kasir', 'id_kasir');
    }
}