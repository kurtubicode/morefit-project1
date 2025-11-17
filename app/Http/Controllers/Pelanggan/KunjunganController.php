<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import
use App\Models\Pelanggan; // <-- Import
use App\Models\Kunjungan; // <-- Import
use Carbon\Carbon; // <-- Import

class KunjunganController extends Controller
{
    // Tentukan kode QR yang valid
    private $validQrCode = 'MOREFIT_CHECKIN_MAIN';

    /**
     * Menampilkan halaman scanner QR.
     */
    public function index()
    {
        return view('pelanggan.kunjungan.index');
    }

    /**
     * Memvalidasi hasil scan QR dan mencatat kunjungan.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'qr_code' => ['required', 'string'],
        ]);

        // 2. Validasi Kode QR
        if ($request->qr_code !== $this->validQrCode) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code Tidak Valid!'
            ]);
        }
        
        // 3. Dapatkan data Pelanggan yang sedang login
        $user = Auth::user();
        $pelanggan = $user->pelanggan; // Kita panggil relasi

        // 4. Validasi Paket Aktif
        if (!$pelanggan->tgl_selesai_paket || Carbon::parse($pelanggan->tgl_selesai_paket)->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Presensi Gagal! Paket Anda sudah kedaluwarsa.'
            ]);
        }

        // 5. Validasi Kunjungan Duplikat (Opsional: 1x check-in per hari)
        $sudahBerkunjungHariIni = Kunjungan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                          ->whereDate('waktu_kunjungan', Carbon::today())
                                          ->exists();
        
        if ($sudahBerkunjungHariIni) {
            return response()->json([
                'success' => true, // Tetap sukses, tapi beri pesan berbeda
                'message' => 'Anda sudah presensi hari ini.'
            ]);
        }

        // 6. Simpan Kunjungan
        Kunjungan::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'waktu_kunjungan' => now(),
        ]);

        // 7. Kirim balasan Sukses
        return response()->json([
            'success' => true,
            'message' => 'Selamat Datang, ' . $user->username . '!'
        ]);
    }
}