<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_chat';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_pengirim',
        'id_penerima',
        'pesan',
        'waktu_kirim',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'waktu_kirim' => 'datetime',
    ];

    /**
     * Relasi belongsTo (satu Chat dimiliki oleh satu User pengirim)
     */
    public function pengirim()
    {
        return $this->belongsTo(User::class, 'id_pengirim', 'id_user');
    }

    /**
     * Relasi belongsTo (satu Chat dimiliki oleh satu User penerima)
     */
    public function penerima()
    {
        return $this->belongsTo(User::class, 'id_penerima', 'id_user');
    }
}
