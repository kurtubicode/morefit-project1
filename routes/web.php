<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Manajer\KaryawanController;
use App\Http\Controllers\Manajer\LaporanController;
use App\Http\Controllers\Karyawan\PresensiController;
use App\Http\Controllers\ChatController;

use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Kasir\RiwayatController;
use App\Http\Controllers\Kasir\PtController;
use App\Http\Controllers\Kasir\PaketController;
use App\Http\Controllers\Kasir\PelangganController;

use App\Http\Controllers\PT\DashboardController;
use App\Http\Controllers\PT\KlienController;
use App\Http\Controllers\PT\JadwalController;
use App\Http\Controllers\PT\ProgresController;

use App\Http\Controllers\Pelanggan\BookingController;
use App\Http\Controllers\Pelanggan\SewaRuanganController;
use App\Http\Controllers\Pelanggan\ProgresController as PelangganProgresController;
use App\Http\Controllers\Pelanggan\KunjunganController;
use App\Http\Controllers\Pelanggan\LanggananController;







Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->jabatan == 'manajer') {
        return view('manajer.dashboard');
    } elseif ($user->jabatan == 'kasir') {

        $presensiAktif = \App\Models\Presensi::where('id_user', $user->id_user)
            ->whereDate('waktu_masuk', \Carbon\Carbon::today())
            ->whereNull('waktu_keluar')
            ->first();

        return view('kasir.dashboard', ['presensiAktif' => $presensiAktif]);
    } elseif ($user->jabatan == 'pt') {
        return app(DashboardController::class)->index();
    } else {
        // Default untuk 'pelanggan'
        return view('pelanggan.dashboard'); // <-- DIUBAH
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/presensi/check-in', [PresensiController::class, 'checkIn'])->name('presensi.checkin');
    Route::post('/presensi/check-out', [PresensiController::class, 'checkOut'])->name('presensi.checkout');
    // 1. Halaman utama chat (menampilkan daftar kontak)
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

    // 2. Halaman untuk melihat obrolan dengan 1 user spesifik
    Route::get('/chat/{userId}', [ChatController::class, 'show'])->name('chat.show');

    // 3. Rute untuk mengirim pesan (POST)
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
});

require __DIR__ . '/auth.php';

// --- GRUP ROUTE UNTUK KASIR ---
Route::middleware(['auth', 'verified', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    route::resource('paket', PaketController::class);
    route::resource('pelanggan', PelangganController::class);
    Route::post('/transaksi/sewa/{id_jadwal_ruangan}/konfirmasi', [TransaksiController::class, 'konfirmasiSewa'])
        ->name('transaksi.sewa.konfirmasi');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/pt', [PtController::class, 'index'])->name('pt.index');
});

// --- GRUP ROUTE UNTUK PT ---
Route::middleware(['auth', 'verified', 'role:pt'])->prefix('pt')->name('pt.')->group(function () {
    Route::get('/klien', [KlienController::class, 'index'])->name('klien.index');
    Route::resource('jadwal', JadwalController::class);
    Route::get('/klien/{pelanggan}/progres', [ProgresController::class, 'index'])
        ->name('progres.index');
    Route::post('/klien/{pelanggan}/progres', [ProgresController::class, 'store'])
        ->name('progres.store');
});


// --- GRUP ROUTE UNTUK MANAJER ---
Route::middleware(['auth', 'verified', 'role:manajer'])->prefix('manajer')->name('manajer.')->group(function () {
    route::resource('karyawan', KaryawanController::class);
    Route::get('laporan/transaksi', [LaporanController::class, 'laporanTransaksi'])
        ->name('laporan.transaksi');
    Route::get('laporan/presensi', [LaporanController::class, 'laporanPresensi'])
        ->name('laporan.presensi');
    Route::get('laporan/pelanggan', [LaporanController::class, 'laporanPelanggan'])
        ->name('laporan.pelanggan');
    Route::get('laporan/kinerja-pt', [LaporanController::class, 'laporanKinerjaPt'])
        ->name('laporan.kinerja_pt');
    Route::get('laporan/transaksi/unduh', [LaporanController::class, 'unduhLaporanTransaksi'])
        ->name('laporan.transaksi.unduh');
});


// --- GRUP ROUTE UNTUK PELANGGAN ---
Route::middleware(['auth', 'verified', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/sewa-ruangan', [SewaRuanganController::class, 'index'])->name('sewa.index');
    Route::post('/sewa-ruangan', [SewaRuanganController::class, 'store'])->name('sewa.store');
    Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::get('/progres', [PelangganProgresController::class, 'index'])->name('progres.index');
    Route::get('/langganan', [LanggananController::class, 'index'])->name('langganan.index');
    Route::post('/langganan', [LanggananController::class, 'store'])->name('langganan.store');
});
