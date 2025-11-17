<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Chat; // Pastikan ini ada
use Illuminate\Support\Facades\DB; // Pastikan ini ada

class ChatController extends Controller
{
    /**
     * Menampilkan halaman utama chat dengan daftar kontak.
     */
    public function index()
    {
        $kontak = $this->getKontakList();
        
        return view('chat.index', [
            'kontak' => $kontak,
            'selectedUser' => null, // Tidak ada user yang dipilih
            'messages' => [], // Tidak ada pesan untuk ditampilkan
        ]);
    }

    /**
     * Menampilkan riwayat chat dengan user tertentu.
     */
    public function show(string $userId)
    {
        $user = Auth::user();
        $kontak = $this->getKontakList();
        
        $selectedUser = User::findOrFail($userId);
        
        // Ambil riwayat pesan antara 2 user ini
        $messages = Chat::where(function ($query) use ($user, $userId) {
                            $query->where('id_pengirim', $user->id_user)
                                  ->where('id_penerima', $userId);
                        })
                        ->orWhere(function ($query) use ($user, $userId) {
                            $query->where('id_pengirim', $userId)
                                  ->where('id_penerima', $user->id_user);
                        })
                        ->orderBy('waktu_kirim', 'asc') // Tampilkan yang terlama di atas
                        ->get();

        return view('chat.index', [ // Kita gunakan view yang sama
            'kontak' => $kontak,
            'selectedUser' => $selectedUser, // User yang sedang diajak bicara
            'messages' => $messages, // Riwayat obrolan
        ]);
    }

    /**
     * Menyimpan pesan baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'id_penerima' => ['required', 'integer', 'exists:users,id_user'],
            'pesan' => ['required', 'string', 'max:1000'],
        ]);

        // 2. Simpan pesan
        Chat::create([
            'id_pengirim' => Auth::id(),
            'id_penerima' => $request->id_penerima,
            'pesan' => $request->pesan,
            'waktu_kirim' => now(),
        ]);

        // 3. Redirect kembali ke halaman obrolan dengan user tersebut
        return redirect()->route('chat.show', $request->id_penerima);
    }

    /**
     * Helper private function untuk mengambil daftar kontak.
     */
    private function getKontakList()
    {
        $user = Auth::user();
        $kontak = [];

        if ($user->jabatan == 'pelanggan') {
            // Jika Pelanggan, tampilkan semua PT
            $kontak = User::where('jabatan', 'pt')->get();
        } 
        elseif ($user->jabatan == 'pt') {
            // Jika PT, tampilkan semua Pelanggan
            $kontak = User::where('jabatan', 'pelanggan')->get();
        }
        return $kontak;
    }
}