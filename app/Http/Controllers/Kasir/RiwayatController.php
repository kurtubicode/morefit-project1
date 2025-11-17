<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi; // <-- 1. IMPORT TRANSAKSI

class RiwayatController extends Controller
{
    /**
     * Menampilkan halaman riwayat transaksi.
     */
    public function index()
    {
        // 2. Ambil semua data transaksi
        // Kita pakai 'with' (PBO) untuk mengambil relasi 'user' dan 'paket'
        // Ini akan mencegah query N+1 (lebih cepat)
        $transaksis = Transaksi::with(['user', 'paket'])
                               ->orderBy('tgl_data', 'desc') // Tampilkan yang terbaru di atas
                               ->get();

        // 3. Hitung total untuk summary
        $totalPendapatan = $transaksis->sum('jumlah');
        $totalTransaksi = $transaksis->count();

        // 4. Kirim data ke view
        return view('kasir.riwayat.index', [
            'transaksis' => $transaksis,
            'totalPendapatan' => $totalPendapatan,
            'totalTransaksi' => $totalTransaksi,
        ]);
    }
}