<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_transaksi';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_user',
        'id_paket',
        'tgl_data',
        'jumlah',
        'metode_pembayaran',
        'catatan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tgl_data' => 'datetime',
    ];

    /**
     * Relasi belongsTo (satu Transaksi dimiliki oleh satu User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi belongsTo (satu Transaksi milik satu Paket)
     */
    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }
}
