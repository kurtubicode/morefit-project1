<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_paket';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'nama_paket',
        'jenis',
        'durasi',
        'harga',
    ];

    /**
     * Relasi hasMany (satu Paket ada di banyak Transaksi)
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_paket', 'id_paket');
    }

    /**
     * Relasi hasMany (satu Paket punya banyak LogPaket)
     */
    public function logPaket()
    {
        return $this->hasMany(LogPaket::class, 'id_paket', 'id_paket');
    }
}