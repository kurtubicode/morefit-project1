<?php

namespace App\Http\Controllers\PT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth
use App\Models\Pt; // <-- Import Pt
use App\Models\JadwalPt; // <-- Import JadwalPt

class JadwalController extends Controller
{
    /**
     * Menampilkan daftar jadwal dan form tambah.
     */
    public function index()
    {
        // 1. Dapatkan data PT yang sedang login
        $pt = Pt::where('id_user', Auth::id())->firstOrFail();

        // 2. Ambil semua jadwal milik PT ini
        $jadwal = JadwalPt::where('id_pt', $pt->id_pt)
                         ->with('pelanggan.user') // Ambil relasi pelanggan & user-nya
                         ->orderBy('waktu', 'desc')
                         ->get();
        
        // 3. Kirim data ke view
        return view('pt.jadwal.index', [
            'jadwal' => $jadwal
        ]);
    }

    /**
     * Menyimpan slot jadwal baru (sebagai 'tersedia').
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'waktu' => ['required', 'date', 'after:now'],
        ]);

        // 2. Dapatkan data PT yang sedang login
        $pt = Pt::where('id_user', Auth::id())->firstOrFail();

        // 3. Simpan slot jadwal baru
        JadwalPt::create([
            'id_pt' => $pt->id_pt,
            'id_pelanggan' => null, // Belum ada yang pesan
            'waktu' => $request->waktu,
            'status' => 'tersedia', // Status default
        ]);

        // 4. Redirect kembali
        return redirect()->route('pt.jadwal.index')->with('success', 'Slot jadwal baru berhasil ditambahkan.');
    }

    public function destroy(string $id)
    {
        // 1. Dapatkan data PT yang sedang login
        $pt = Pt::where('id_user', Auth::id())->firstOrFail();
        
        // 2. Cari jadwal, pastikan milik PT ini
        $jadwal = JadwalPt::where('id_pt', $pt->id_pt)
                         ->where('id_jadwal_pt', $id)
                         ->firstOrFail();

        // 3. Logika Keamanan: Hanya boleh hapus jika status 'tersedia'
        if ($jadwal->status != 'tersedia') {
            return redirect()->route('pt.jadwal.index')->with('error', 'Tidak bisa menghapus jadwal yang sudah dipesan atau selesai.');
        }

        // 4. Hapus jadwal
        $jadwal->delete();

        // 5. Redirect kembali
        return redirect()->route('pt.jadwal.index')->with('success', 'Slot jadwal berhasil dihapus.');
    }

    // ... (method lain akan kita isi nanti) ...
}