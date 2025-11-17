<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Pastikan ini ada jika menggunakan Sanctum/API

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable; // Tambahkan HasApiTokens

    /**
     * Menentukan Primary Key tabel users
     */
    protected $primaryKey = 'id_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username', // <-- Diganti dari 'name'
        'email',
        'password',
        'nama_lengkap', // <-- Ditambahkan
        'jabatan', // <-- Ditambahkan
        'no_hp', // <-- Ditambahkan
        'alamat', // <-- Ditambahkan
        'status_akun', // <-- Ditambahkan
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===================================================================
    // RELASI ELOQUENT (PBO)
    // ===================================================================

    /**
     * Relasi one-to-one ke model Pelanggan.
     */
    public function pelanggan()
    {
        // hasOne(NamaClass, 'foreign_key_di_tabel_tujuan', 'local_key_di_tabel_ini')
        return $this->hasOne(Pelanggan::class, 'id_user', 'id_user');
    }

    /**
     * Relasi one-to-one ke model Pt.
     */
    public function pt()
    {
        return $this->hasOne(Pt::class, 'id_user', 'id_user');
    }

    /**
     * Relasi one-to-one ke model Kasir.
     */
    public function kasir()
    {
        return $this->hasOne(Kasir::class, 'id_user', 'id_user');
    }

    /**
     * Relasi one-to-one ke model Manajer.
     */
    public function manajer()
    {
        return $this->hasOne(Manajer::class, 'id_user', 'id_user');
    }

    /**
     * Relasi one-to-many ke model Transaksi.
     */
    public function transaksi()
    {
        // hasMany(NamaClass, 'foreign_key_di_tabel_tujuan', 'local_key_di_tabel_ini')
        return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
    }

    /**
     * Relasi one-to-many ke model Presensi.
     */
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'id_user', 'id_user');
    }

    /**
     * Relasi one-to-many ke model Chat (sebagai pengirim).
     */
    public function chatPengirim()
    {
        return $this->hasMany(Chat::class, 'id_pengirim', 'id_user');
    }

    /**
     * Relasi one-to-many ke model Chat (sebagai penerima).
     */
    public function chatPenerima()
    {
        return $this->hasMany(Chat::class, 'id_penerima', 'id_user');
    }

    /**
     * Relasi one-to-many ke model JadwalRuangan (sebagai user yg mem-booking).
     */
    public function jadwalRuangan()
    {
        return $this->hasMany(JadwalRuangan::class, 'id_user', 'id_user');
    }
}
