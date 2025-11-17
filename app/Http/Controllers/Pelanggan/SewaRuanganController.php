<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import
use App\Models\Pelanggan; // <-- Import
use App\Models\JadwalRuangan; // <-- Import
use Carbon\Carbon; // <-- Import

class SewaRuanganController extends Controller
{
    /**
     * Menampilkan halaman sewa ruangan.
     */
    public function index()
    {
        // 1. Dapatkan data Pelanggan yang sedang login
        $pelanggan = Pelanggan::where('id_user', Auth::id())->firstOrFail();

        // 2. Ambil riwayat sewa pelanggan ini
        $sewa_saya = JadwalRuangan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                  ->orderBy('tgl_sewa', 'desc')
                                  ->get();
        
        // 3. Ambil jadwal ruangan yang terisi HARI INI
        $jadwal_terisi = JadwalRuangan::where('tgl_sewa', today())
                                      ->where('status', '!=', 'dibatalkan')
                                      ->orderBy('waktu_mulai', 'asc')
                                      ->get();
        
        // 4. Kirim data ke view
        return view('pelanggan.sewa.index', [
            'sewa_saya' => $sewa_saya,
            'jadwal_terisi' => $jadwal_terisi,
        ]);
    }

    /**
     * Menyimpan booking ruangan baru.
     */
    public function store(Request $request)
    {
        // 1. Dapatkan data Pelanggan yang sedang login
        $pelanggan = Pelanggan::where('id_user', Auth::id())->firstOrFail();

        // 2. Validasi input
        $request->validate([
            'tgl_sewa' => ['required', 'date', 'after_or_equal:today'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['required', 'date_format:H:i', 'after:waktu_mulai'],
        ]);

        $tglSewa = $request->tgl_sewa;
        $mulai = $request->waktu_mulai;
        $selesai = $request->waktu_selesai;

        // 3. LOGIKA CEK KONFLIK JADWAL
        $konflik = JadwalRuangan::where('tgl_sewa', $tglSewa)
            ->where('status', '!=', 'dibatalkan')
            ->where(function ($query) use ($mulai, $selesai) {
                // Cek jika waktu_mulai baru ada di antara jadwal yg ada
                $query->whereBetween('waktu_mulai', [$mulai, $selesai])
                      // Cek jika waktu_selesai baru ada di antara jadwal yg ada
                      ->orWhereBetween('waktu_selesai', [$mulai, $selesai])
                      // Cek jika jadwal yg ada "terkurung" di dalam jadwal baru
                      ->orWhere(function ($q) use ($mulai, $selesai) {
                          $q->where('waktu_mulai', '<', $mulai)
                            ->where('waktu_selesai', '>', $selesai);
                      });
            })->exists(); // 'exists()' mengembalikan true jika ada konflik

        if ($konflik) {
            return redirect()->route('pelanggan.sewa.index')
                             ->with('error', 'Jadwal bentrok! Ruangan sudah dipesan pada rentang waktu tersebut.')
                             ->withInput(); // Mengembalikan input sebelumnya
        }

        // 4. Jika tidak ada konflik, buat booking
        JadwalRuangan::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'id_user' => Auth::id(), // Dicatat oleh user yg login
            'tgl_sewa' => $tglSewa,
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai,
            'status' => 'dipesan', // Nanti harus bayar di kasir
        ]);

        return redirect()->route('pelanggan.sewa.index')->with('success', 'Booking ruangan berhasil! Silakan lakukan pembayaran di kasir.');
    }
}