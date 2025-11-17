<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPaket extends Model
{
    use HasFactory;

    /**
     * Menentukan Primary Key
     */
    protected $primaryKey = 'id_log';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'id_paket',
        'id_kasir',
        'detail_perubahan',
        'catatan',
    ];

    /**
     * Relasi belongsTo (satu Log milik satu Paket)
     */
    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }

    /**
     * Relasi belongsTo (satu Log dibuat oleh satu Kasir)
     */
    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir', 'id_kasir');
    }
}