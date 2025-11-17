<?php

namespace App\Http\Controllers\PT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth
use App\Models\User; // <-- Import User
use App\Models\Pt; // <-- Import Pt
use App\Models\JadwalPt; // <-- Import JadwalPt
use App\Models\Presensi; // <-- Import Presensi
use Carbon\Carbon; // <-- Import Carbon

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard untuk Personal Trainer.
     */
    public function index()
    {
        // 1. Dapatkan data PT yang sedang login
        // Kita butuh 'id_pt' untuk mencari relasi
        $id_user_pt = Auth::id();
        $pt = Pt::where('id_user', $id_user_pt)->first();
        
        // 2. Ambil data Jadwal PT ini (yang akan datang)
        $jadwal = JadwalPt::where('id_pt', $pt->id_pt)
                         ->where('waktu', '>=', now()) // Hanya tampilkan jadwal yg akan datang
                         ->with('pelanggan.user') // Ambil relasi pelanggan & user-nya
                         ->orderBy('waktu', 'asc')
                         ->get();

        // 3. Ambil daftar Klien (Pelanggan)
        // Kita ambil dari jadwal yang pernah/akan ada
        $klien_ids = JadwalPt::where('id_pt', $pt->id_pt)
                             ->distinct()
                             ->pluck('id_pelanggan');
                             
        $klien = \App\Models\Pelanggan::whereIn('id_pelanggan', $klien_ids)
                                    ->with('user')
                                    ->get();

        $presensiAktif = Presensi::where('id_user', Auth::id())
                            ->whereDate('waktu_masuk', Carbon::today())
                            ->whereNull('waktu_keluar')
                            ->first();

        // 4. Kirim data ke view
        return view('pt.dashboard.index', [
            'jadwal' => $jadwal,
            'klien' => $klien,
            'presensiAktif' => $presensiAktif,


            
        ]);


    }
}