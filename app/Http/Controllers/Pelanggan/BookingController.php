<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth
use App\Models\Pelanggan; // <-- Import Pelanggan
use App\Models\JadwalPt; // <-- Import JadwalPt
use Illuminate\Support\Facades\DB; // <-- Import DB untuk transaksi

class BookingController extends Controller
{
    /**
     * Menampilkan halaman booking (jadwal saya & jadwal tersedia).
     */
    public function index()
    {
        // 1. Dapatkan data Pelanggan yang sedang login
        $pelanggan = Pelanggan::where('id_user', Auth::id())->firstOrFail();

        // 2. Ambil jadwal yang SUDAH dipesan oleh pelanggan ini
        $jadwal_saya = JadwalPt::where('id_pelanggan', $pelanggan->id_pelanggan)
                              ->where('waktu', '>=', now()) // Hanya yg akan datang
                              ->with('pt.user') // Ambil relasi PT & user-nya
                              ->orderBy('waktu', 'asc')
                              ->get();
        
        // 3. Ambil jadwal yang TERSEDIA dari SEMUA PT
        $jadwal_tersedia = JadwalPt::where('status', 'tersedia')
                                  ->where('waktu', '>=', now()) // Hanya yg akan datang
                                  ->with('pt.user') // Ambil relasi PT & user-nya
                                  ->orderBy('waktu', 'asc')
                                  ->get();
        
        // 4. Kirim data ke view
        return view('pelanggan.booking.index', [
            'jadwal_saya' => $jadwal_saya,
            'jadwal_tersedia' => $jadwal_tersedia,
        ]);
    }

    /**
     * Menyimpan (mem-booking) jadwal.
     * (Akan kita isi nanti)
     */
    

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'id_jadwal_pt' => ['required', 'integer', 'exists:jadwal_pts,id_jadwal_pt'],
        ]);

        // 2. Dapatkan data Pelanggan yang sedang login
        $pelanggan = Pelanggan::where('id_user', Auth::id())->firstOrFail();

        // 3. Logika Booking (Atomic Transaction)
        // Kita gunakan DB::transaction untuk mencegah 2 orang
        // mem-booking slot yang sama di waktu yang bersamaan (race condition)
        try {
            DB::transaction(function () use ($request, $pelanggan) {
                
                // Cari jadwal & KUNCI baris ini agar tidak bisa diubah proses lain
                $jadwal = JadwalPt::where('id_jadwal_pt', $request->id_jadwal_pt)
                                  ->lockForUpdate() // Ini bagian penting
                                  ->firstOrFail(); 

                // 4. Cek apakah status masih 'tersedia'
                if ($jadwal->status != 'tersedia') {
                    // Jika sudah dipesan orang lain, batalkan transaksi
                    throw new \Exception('Slot jadwal ini sudah dipesan oleh orang lain.');
                }
                
                // 5. Update jadwal
                $jadwal->update([
                    'id_pelanggan' => $pelanggan->id_pelanggan,
                    'status' => 'dipesan',
                ]);

            });
        } catch (\Exception $e) {
            // Jika terjadi error (misal, slot sudah dipesan)
            return redirect()->route('pelanggan.booking.index')->with('error', $e->getMessage());
        }

        // 6. Redirect kembali dengan pesan sukses
        return redirect()->route('pelanggan.booking.index')->with('success', 'Booking sesi berhasil dikonfirmasi!');
    }
}