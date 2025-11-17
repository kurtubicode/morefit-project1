<?php

namespace App\Http\Controllers\PT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import
use App\Models\Pelanggan; // <-- Import
use App\Models\Pt; // <-- Import
use App\Models\RiwayatLatihan; // <-- Import

class ProgresController extends Controller
{
    /**
     * Menampilkan riwayat progres & form tambah.
     * {pelanggan} akan otomatis diambil oleh Laravel (Route Model Binding).
     */
    public function index(Pelanggan $pelanggan)
    {
        // 1. Dapatkan data PT yang sedang login
        $pt = Pt::where('id_user', Auth::id())->firstOrFail();

        // 2. Ambil riwayat latihan untuk pelanggan ini,
        //    yang dibuat oleh PT ini
        $riwayat = RiwayatLatihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                 ->where('id_pt', $pt->id_pt)
                                 ->orderBy('tgl_latihan', 'desc')
                                 ->get();

        // 3. Kirim data ke view
        return view('pt.progres.index', [
            'pelanggan' => $pelanggan,
            'riwayat' => $riwayat,
        ]);
    }

    /**
     * Menyimpan catatan progres baru.
     */
    public function store(Request $request, Pelanggan $pelanggan)
    {
        // 1. Dapatkan data PT yang sedang login
        $pt = Pt::where('id_user', Auth::id())->firstOrFail();

        // 2. Validasi input
        $request->validate([
            'catatan_pt' => ['required', 'string'],
            'tgl_latihan' => ['required', 'date'],
        ]);

        // 3. Simpan catatan baru
        RiwayatLatihan::create([
            'id_pt' => $pt->id_pt,
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'tgl_latihan' => $request->tgl_latihan,
            'catatan_pt' => $request->catatan_pt,
            // 'catatan_pelanggan' bisa diisi nanti (misal jika pelanggan bisa membalas)
        ]);

        // 4. Redirect kembali
        return redirect()->route('pt.progres.index', $pelanggan->id_pelanggan)
                         ->with('success', 'Catatan progres berhasil disimpan.');
    }
}