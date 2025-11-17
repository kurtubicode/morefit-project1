<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paket; // <-- Import Model Paket

class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paket::create([
            'nama_paket' => 'Paket 1 Bulan',
            'jenis' => 'gym',
            'durasi' => 30, // durasi dalam hari
            'pake_pt' => false,
            'harga' => 200000,
        ]);

        Paket::create([
            'nama_paket' => 'Paket 1 Bulan w/ PT',
            'jenis' => 'gym',
            'durasi' => 30,
            'pake_pt' => true,
            'harga' => 650000,
        ]);
        
        Paket::create([
            'nama_paket' => 'Paket 3 Bulan',
            'jenis' => 'gym',
            'durasi' => 90,
            'pake_pt' => false,
            'harga' => 500000,
        ]);
    }
}