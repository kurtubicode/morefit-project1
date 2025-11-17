<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // <-- 1. IMPORT MODEL USER
use App\Models\Kasir; // Import Kasir
use App\Models\Pt; // Import PT
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    /**
     * Menampilkan daftar karyawan (Kasir & PT).
     */
    public function index()
    {
        // 2. Ambil semua user yang jabatannya 'kasir' atau 'pt'
        $karyawans = User::whereIn('jabatan', ['kasir', 'pt'])->get();

        // 3. Kirim data ke view
        return view('manajer.karyawan.index', [
            'karyawans' => $karyawans
        ]);
    }

    /**
     * Menampilkan form untuk menambah karyawan baru.
     */
    public function create()
    {
        // 4. Cukup tampilkan view form
        return view('manajer.karyawan.create');
    }

    // ... (store, show, edit, update, destroy akan kita isi nanti) ...
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'jabatan' => ['required', 'string', 'in:kasir,pt'], // Pastikan hanya kasir atau pt
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Buat User baru
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'jabatan' => $request->jabatan,
            'status_akun' => true, // Langsung aktif
        ]);

        // 3. Buat data di tabel relasi (Kasir atau Pt)
        if ($request->jabatan == 'kasir') {
            Kasir::create(['id_user' => $user->id_user]);
        } elseif ($request->jabatan == 'pt') {
            Pt::create(['id_user' => $user->id_user]);
        }

        // 4. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('manajer.karyawan.index')->with('success', 'Karyawan baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit karyawan.
     */
    public function edit(string $id)
    {
        $karyawan = User::findOrFail($id);
        
        // Pastikan hanya bisa edit Kasir atau PT
        if (!in_array($karyawan->jabatan, ['kasir', 'pt'])) {
            return redirect()->route('manajer.karyawan.index')->with('error', 'User tidak valid.');
        }

        return view('manajer.karyawan.edit', ['karyawan' => $karyawan]);
    }

    /**
     * Mengupdate data karyawan di database.
     */
    public function update(Request $request, string $id)
    {
        $karyawan = User::findOrFail($id);

        // 1. Validasi
        $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($karyawan->id_user, 'id_user')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($karyawan->id_user, 'id_user')],
            'jabatan' => ['required', 'string', 'in:kasir,pt'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()], // Password opsional
        ]);

        // 2. Update data dasar
        $karyawan->username = $request->username;
        $karyawan->email = $request->email;
        $karyawan->jabatan = $request->jabatan;

        // 3. Update password (jika diisi)
        if ($request->filled('password')) {
            $karyawan->password = Hash::make($request->password);
        }
        
        // 4. Update data relasi (jika jabatannya berubah)
        // Ini untuk memastikan data di tabel kasirs/pts tetap sinkron
        if ($karyawan->isDirty('jabatan')) {
            if ($request->jabatan == 'kasir') {
                Pt::where('id_user', $karyawan->id_user)->delete(); // Hapus dari PT
                Kasir::firstOrCreate(['id_user' => $karyawan->id_user]); // Tambah/pastikan ada di Kasir
            } else { // jika 'pt'
                Kasir::where('id_user', $karyawan->id_user)->delete(); // Hapus dari Kasir
                Pt::firstOrCreate(['id_user' => $karyawan->id_user]); // Tambah/pastikan ada di PT
            }
        }

        $karyawan->save(); // Simpan semua perubahan

        return redirect()->route('manajer.karyawan.index')->with('success', 'Data karyawan berhasil diupdate.');
    }
    
    /**
     * Menghapus karyawan dari database.
     */
    public function destroy(string $id)
    {
        $karyawan = User::findOrFail($id);

        // Validasi (jangan sampai manajer hapus manajer lain/pelanggan)
        if (!in_array($karyawan->jabatan, ['kasir', 'pt'])) {
            return redirect()->route('manajer.karyawan.index')->with('error', 'User tidak valid.');
        }

        // Hapus data relasi dulu (di tabel kasirs atau pts)
        if ($karyawan->jabatan == 'kasir') {
            Kasir::where('id_user', $karyawan->id_user)->delete();
        } elseif ($karyawan->jabatan == 'pt') {
            Pt::where('id_user', $karyawan->id_user)->delete();
        }

        // Hapus data user
        $karyawan->delete();

        return redirect()->route('manajer.karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}