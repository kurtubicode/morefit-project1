<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import
use App\Models\Paket; // <-- Import
use App\Models\Pelanggan; // <-- Import
use App\Models\Transaksi; // <-- Import
use Carbon\Carbon; // <-- Import

class LanggananController extends Controller
{
    /**
     * Menampilkan halaman daftar paket untuk dibeli.
     */
    public function index()
    {
        $pakets = Paket::all();
        
        return view('pelanggan.langganan.index', [
            'pakets' => $pakets,
        ]);
    }

    /**
     * Memproses pembelian paket oleh pelanggan.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'id_paket' => ['required', 'integer', 'exists:pakets,id_paket'],
            'metode_pembayaran' => ['required', 'string', 'in:tunai,qris,transfer'],
        ]);

        // 2. Ambil data yang diperlukan
        $user = Auth::user();
        $paket = Paket::findOrFail($request->id_paket);
        $pelanggan = $user->pelanggan; // Ambil dari relasi

        // 3. Simpan data ke tabel 'transaksis'
        Transaksi::create([
            'id_user' => $user->id_user,
            'id_paket' => $request->id_paket,
            'tgl_data' => now(),
            'jumlah' => $paket->harga,
            'metode_pembayaran' => $request->metode_pembayaran,
            'catatan' => 'Pembelian self-service oleh pelanggan.',
        ]);

        // 4. Update masa aktif pelanggan (logika yang sama persis dgn POS)
        $tgl_selesai_sekarang = $pelanggan->tgl_selesai_paket ? Carbon::parse($pelanggan->tgl_selesai_paket) : now();
        
        if ($tgl_selesai_sekarang->isPast()) {
            $tgl_selesai_baru = now()->addDays($paket->durasi);
        } else {
            $tgl_selesai_baru = $tgl_selesai_sekarang->addDays($paket->durasi);
        }

        $pelanggan->update([
            'tgl_selesai_paket' => $tgl_selesai_baru
        ]);

        // 5. Redirect kembali dengan pesan sukses
        return redirect()->route('pelanggan.langganan.index')->with('success', 'Pembelian paket berhasil! Masa aktif Anda telah diperbarui.');
    }
}