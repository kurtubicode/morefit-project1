<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Http\Request;
use App\Models\User; // <-- 1. IMPORT MODEL USER
use App\Models\Pelanggan; // <-- 1. IMPORT MODEL PELANGGAN
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index()
    {
        // 2. Ambil semua user yang jabatannya 'pelanggan'
        // Kita pakai relasi 'pelanggan' untuk join data
        $pelanggans = User::where('jabatan', 'pelanggan')
                           ->with('pelanggan') // Ambil data dari tabel 'pelanggans'
                           ->get();

        // 3. Kirim data ke view
        return view('kasir.pelanggan.index', [
            'pelanggans' => $pelanggans
        ]);
    }

    /**
     * Menampilkan form untuk menambah pelanggan baru.
     */
    public function create()
    {
        // 4. Cukup tampilkan view form
        return view('kasir.pelanggan.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            // Validasi untuk tabel 'users'
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'no_hp' => ['nullable', 'string', 'max:20'],

            // Validasi untuk tabel 'pelanggans'
            'bb' => ['nullable', 'string', 'max:10'],
            'tb' => ['nullable', 'string', 'max:10'],
        ]);

        // 2. Buat User baru
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_hp' => $request->no_hp,
            'jabatan' => 'pelanggan', // <-- DISET OTOMATIS
            'status_akun' => true, 
        ]);

        // 3. Buat data di tabel relasi 'pelanggans'
        Pelanggan::create([
            'id_user' => $user->id_user,
            'tgl_bergabung' => now(), // Set tanggal bergabung hari ini
            'bb' => $request->bb,
            'tb' => $request->tb,
        ]);

        // 4. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('kasir.pelanggan.index')->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }
    public function edit(string $id)
    {
        // $id di sini adalah id_user
        $user = User::with('pelanggan')->where('jabatan', 'pelanggan')->findOrFail($id);
        
        return view('kasir.pelanggan.edit', ['user' => $user]);
    }

    public function update(Request $request, string $id)
    {
        // $id di sini adalah id_user
        $user = User::with('pelanggan')->findOrFail($id);

        // 1. Validasi
        $request->validate([
            // Validasi untuk tabel 'users'
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id_user, 'id_user')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id_user, 'id_user')],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()], // Password opsional
            
            // Validasi untuk tabel 'pelanggans'
            'bb' => ['nullable', 'string', 'max:10'],
            'tb' => ['nullable', 'string', 'max:10'],
        ]);

        // 2. Update data di tabel 'users'
        $user->username = $request->username;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;

        // 3. Update password (jika diisi)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save(); // Simpan perubahan di tabel 'users'

        // 4. Update data di tabel 'pelanggans'
        // Kita gunakan 'updateOrCreate' untuk keamanan jika data 'pelanggan' belum ada
        $user->pelanggan()->updateOrCreate(
            ['id_user' => $user->id_user], // Kunci pencarian
            [ // Data yang di-update
                'bb' => $request->bb,
                'tb' => $request->tb,
            ]
        );

        // 5. Redirect kembali
        return redirect()->route('kasir.pelanggan.index')->with('success', 'Data pelanggan berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        // $id di sini adalah id_user
        $user = User::where('jabatan', 'pelanggan')->findOrFail($id);

        // Catatan: Data relasi di 'pelanggans' akan terhapus otomatis
        // jika Anda sudah mengatur 'onDelete('cascade')' di file migrasi.
        // Jika belum, kita hapus manual:
        $user->pelanggan()->delete();
        
        // Hapus data user
        $user->delete();

        return redirect()->route('kasir.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    // ... (store, show, edit, update, destroy akan kita isi nanti) ...
}