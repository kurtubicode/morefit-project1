<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket; // <-- 1. IMPORT MODEL PAKET
use Illuminate\Validation\Rule;

class PaketController extends Controller
{
    /**
     * Menampilkan daftar paket.
     */
    public function index()
    {
        // 2. Ambil semua data paket dari database
        $pakets = Paket::all();

        // 3. Kirim data ke view
        return view('kasir.paket.index', [
            'pakets' => $pakets
        ]);
    }

    /**
     * Menampilkan form untuk menambah paket baru.
     */
    public function create()
    {
        // 4. Cukup tampilkan view form
        return view('kasir.paket.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_paket' => ['required', 'string', 'max:255', 'unique:' . Paket::class],
            'using_pt' => ['required', 'boolean'],
            'jenis' => ['required', 'string', 'in:gym,kelas'],
            'durasi' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
        ]);

        // 2. Buat Paket baru
        Paket::create([
            'nama_paket' => $request->nama_paket,
            'using_pt' => $request->using_pt,
            'jenis' => $request->jenis,
            'durasi' => $request->durasi,
            'harga' => $request->harga,
        ]);

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('kasir.paket.index')->with('success', 'Paket baru berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $paket = Paket::findOrFail($id);
        return view('kasir.paket.edit', ['paket' => $paket]);
    }

    public function update(Request $request, string $id)
    {
        $paket = Paket::findOrFail($id);

        // 1. Validasi
        $request->validate([
            'nama_paket' => ['required', 'string', 'max:255', Rule::unique('pakets')->ignore($paket->id_paket, 'id_paket')],
            'using_pt' => ['required', 'boolean'],
            'jenis' => ['required', 'string', 'in:gym,kelas'],
            'durasi' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
        ]);

        // 2. Update data
        $paket->update([
            'nama_paket' => $request->nama_paket,
            'using_pt' => $request->using_pt,
            'jenis' => $request->jenis,
            'durasi' => $request->durasi,
            'harga' => $request->harga,
        ]);

        // 3. Redirect kembali
        return redirect()->route('kasir.paket.index')->with('success', 'Data paket berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $paket = Paket::findOrFail($id);

        // Tambahan: Cek relasi jika perlu.
        // Misalnya, jika paket sudah pernah dibeli (ada di 'transaksis'),
        // mungkin Anda tidak ingin menghapusnya, tapi menonaktifkannya.
        // Untuk saat ini, kita akan langsung hapus.

        $paket->delete();

        return redirect()->route('kasir.paket.index')->with('success', 'Paket berhasil dihapus.');
    }

    // ... (store, show, edit, update, destroy akan kita isi nanti) ...
}
