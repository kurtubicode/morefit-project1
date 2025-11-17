<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_presensi';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_user',
        'waktu_masuk',
        'waktu_keluar',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    /**
     * Relasi belongsTo (satu Presensi dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}