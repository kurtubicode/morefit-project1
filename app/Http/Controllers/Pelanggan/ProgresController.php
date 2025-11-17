<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import
use App\Models\Pelanggan; // <-- Import
use App\Models\RiwayatLatihan; // <-- Import

class ProgresController extends Controller
{
    /**
     * Menampilkan riwayat progres latihan pelanggan.
     */
    public function index()
    {
        // 1. Dapatkan data Pelanggan yang sedang login
        $pelanggan = Pelanggan::where('id_user', Auth::id())->firstOrFail();

        // 2. Ambil semua riwayat latihan untuk pelanggan ini
        $riwayat = RiwayatLatihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                 ->with('pt.user') // Ambil relasi PT & user-nya
                                 ->orderBy('tgl_latihan', 'desc')
                                 ->get();

        // 3. Kirim data ke view
        return view('pelanggan.progres.index', [
            'riwayat' => $riwayat,
        ]);
    }
}