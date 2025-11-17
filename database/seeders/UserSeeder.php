<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <-- Import Hash
use App\Models\User;
use App\Models\Manajer;
use App\Models\Kasir;
use App\Models\Pt;
use App\Models\Pelanggan;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- 1. AKUN MANAJER ---
        $manajer = User::create([
            'username' => 'manajer',
            'nama_lengkap'=> fake()->name(),
            'email' => 'manajer@morefit.com',
            'password' => Hash::make('password'), // password default: 'password'
            'jabatan' => 'manajer',
            'no_hp' => '081234560001',
            'status_akun' => 1,
        ]);
        // Buat data relasinya di tabel manajers
        Manajer::create(['id_user' => $manajer->id_user]);


        // --- 2. AKUN KASIR ---
        $kasir = User::create([
            'username' => 'kasir_dani',
            'email' => 'kasir@morefit.com',
            'nama_lengkap'=> fake()->name(),
            'password' => Hash::make('password'),
            'jabatan' => 'kasir',
            'no_hp' => '081234560002',
            'status_akun' => 1,
        ]);
        // Buat data relasinya di tabel kasirs
        Kasir::create(['id_user' => $kasir->id_user]);


        // --- 3. AKUN PERSONAL TRAINER (PT) ---
        $pt = User::create([
            'username' => 'pt_putra',
            'email' => 'putra@morefit.com',
            'nama_lengkap'=> fake()->name(),
            'password' => Hash::make('password'),
            'jabatan' => 'pt',
            'no_hp' => '081234560003',
            'status_akun' => 1,
        ]);
        // Buat data relasinya di tabel pts
        Pt::create(['id_user' => $pt->id_user]);


        // --- 4. AKUN PELANGGAN 1 ---
        $pelanggan1 = User::create([
            'username' => 'baskara',
            'email' => 'baskara@gmail.com',
            'nama_lengkap'=> fake()->name(),
            'password' => Hash::make('password'),
            'jabatan' => 'pelanggan',
            'no_hp' => '081234560004',
            'status_akun' => 1,
        ]);
        // Buat data relasinya di tabel pelanggans
        Pelanggan::create([
            'id_user' => $pelanggan1->id_user,
            'tgl_bergabung' => now(),
            'bb' => '70',
            'tb' => '175',
        ]);


        // --- 5. AKUN PELANGGAN 2 ---
        $pelanggan2 = User::create([
            'username' => 'bruno',
            'email' => 'bruno@gmail.com',
            'nama_lengkap'=> fake()->name(),
            'password' => Hash::make('password'),
            'jabatan' => 'pelanggan',
            'no_hp' => '081234560005',
            'status_akun' => 1,
        ]);
        // Buat data relasinya di tabel pelanggans
        Pelanggan::create([
            'id_user' => $pelanggan2->id_user,
            'tgl_bergabung' => now(),
            'bb' => '68',
            'tb' => '170',
        ]);
    }
}