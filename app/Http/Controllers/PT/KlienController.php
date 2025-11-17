<?php

namespace App\Http\Controllers\PT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth
use App\Models\Pt; // <-- Import Pt
use App\Models\JadwalPt; // <-- Import JadwalPt
use App\Models\Pelanggan; // <-- Import Pelanggan

class KlienController extends Controller
{
    /**
     * Menampilkan daftar klien (pelanggan) untuk PT.
     */
    public function index()
    {
        // 1. Dapatkan data PT yang sedang login
        $id_user_pt = Auth::id();
        $pt = Pt::where('id_user', $id_user_pt)->firstOrFail();

        // 2. Ambil daftar ID Klien (Pelanggan) unik
        //    berdasarkan riwayat jadwal dengan PT ini.
        $klien_ids = JadwalPt::where('id_pt', $pt->id_pt)
                             ->distinct()
                             ->pluck('id_pelanggan');
                             
        // 3. Ambil data lengkap Klien (Pelanggan)
        $klien = Pelanggan::whereIn('id_pelanggan', $klien_ids)
                           ->with('user') // Ambil relasi user (untuk nama, email, dll)
                           ->get();

        // 4. Kirim data ke view
        return view('pt.klien.index', [
            'klien' => $klien,
        ]);
    }
}