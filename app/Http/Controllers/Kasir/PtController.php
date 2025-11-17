<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // <-- 1. IMPORT USER

class PtController extends Controller
{
    /**
     * Menampilkan daftar Personal Trainer.
     */
    public function index()
    {
        // 2. Ambil semua user yang jabatannya 'pt'
        $pts = User::where('jabatan', 'pt')
                   ->orderBy('username')
                   ->get();

        // 3. Kirim data ke view
        return view('kasir.pt.index', [
            'pts' => $pts,
        ]);
    }
}