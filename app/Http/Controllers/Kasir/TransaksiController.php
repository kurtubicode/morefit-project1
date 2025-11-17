<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket; // <-- 1. IMPORT PAKET
use App\Models\User;  // <-- 2. IMPORT USER (untuk Pelanggan)
use Carbon\Carbon;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\JadwalRuangan;


class TransaksiController extends Controller
{
    /**
     * Menampilkan halaman POS (Point of Sale).
     */
    public function index()
    {
        // 3. Ambil semua data yang diperlukan
        $pakets = Paket::all();
        $pelanggans = User::where('jabatan', 'pelanggan')->orderBy('username')->get();

        // Data untuk Tab 2 (Booking Ruangan)
        $bookingsRuangan = JadwalRuangan::where('status', 'dipesan')
            ->with('pelanggan.user')
            ->orderBy('tgl_sewa', 'asc')
            ->get();

        // Kirim semua data ke view
        return view('kasir.transaksi.index', [
            'pakets' => $pakets,
            'pelanggans' => $pelanggans,
            'bookingsRuangan' => $bookingsRuangan, // <-- Kirim data baru
        ]);
    }

    /**
     * Menyimpan transaksi baru.
     * (Akan kita isi nanti)
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'id_paket' => ['required', 'integer', 'exists:pakets,id_paket'],
            'id_user' => ['required', 'integer', 'exists:users,id_user'], // Ini adalah id_user pelanggan
            'metode_pembayaran' => ['required', 'string', 'in:tunai,qris,transfer'],
        ]);

        // 2. Ambil data yang diperlukan
        $paket = Paket::findOrFail($request->id_paket);
        $pelanggan = Pelanggan::where('id_user', $request->id_user)->firstOrFail();

        // 3. Simpan data ke tabel 'transaksis'
        Transaksi::create([
            'id_user' => $request->id_user,
            'id_paket' => $request->id_paket,
            'tgl_data' => now(), // Tanggal transaksi hari ini
            'jumlah' => $paket->harga, // Ambil harga dari paket
            'metode_pembayaran' => $request->metode_pembayaran,
            'catatan' => 'Transaksi POS oleh kasir.',
        ]);

        // 4. Update masa aktif pelanggan di tabel 'pelanggans'
        $tgl_selesai_sekarang = $pelanggan->tgl_selesai_paket ? Carbon::parse($pelanggan->tgl_selesai_paket) : now();

        // Jika paket sudah kedaluwarsa, mulai dari hari ini.
        // Jika masih aktif, tambahkan durasi ke tanggal selesai.
        if ($tgl_selesai_sekarang->isPast()) {
            $tgl_selesai_baru = now()->addDays($paket->durasi);
        } else {
            $tgl_selesai_baru = $tgl_selesai_sekarang->addDays($paket->durasi);
        }

        $pelanggan->update([
            'tgl_selesai_paket' => $tgl_selesai_baru
        ]);

        // 5. Redirect kembali dengan pesan sukses
        return redirect()->route('kasir.transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
    }
    public function konfirmasiSewa(Request $request, string $id_jadwal_ruangan)
    {
        // 1. Cari booking yang statusnya 'dipesan'
        $booking = JadwalRuangan::where('id_jadwal_ruangan', $id_jadwal_ruangan)
            ->where('status', 'dipesan')
            ->firstOrFail();

        // 2. Ubah statusnya menjadi 'selesai' (lunas)
        $booking->update([
            'status' => 'selesai'
        ]);

        // 3. Redirect kembali dengan pesan sukses
        return redirect()->route('kasir.transaksi.index')->with('success', 'Pembayaran sewa ruangan berhasil dikonfirmasi!');
    }
}
