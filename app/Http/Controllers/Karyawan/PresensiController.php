<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Presensi;
use Carbon\Carbon;

class PresensiController extends Controller
{
    // Tentukan Koordinat & Jarak (RADIUS) Lokasi Gym
    // INI CONTOH KOORDINAT UNTUK PUSAT KOTA SUBANG
    // GANTI DENGAN KOORDINAT MOREFIT+ YANG SEBENARNYA!
    private $lokasiGym = [
        'latitude' => -6.555112, 
        'longitude' => 107.804784
    ];
    private $radiusMaksimal = 2; // dalam Kilometer (0.1 km = 100 meter)

    /**
     * Proses Check-in Karyawan
     */
    public function checkIn(Request $request)
    {
        // 1. Validasi input (termasuk koordinat dari JS)
        $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $lokasiKaryawan = [
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ];

        // 2. Hitung Jarak
        $jarak = $this->haversineDistance($this->lokasiGym, $lokasiKaryawan);

        // 3. Validasi Jarak
        if ($jarak > $this->radiusMaksimal) {
            return redirect()->back()->with('error_presensi', 'Presensi Gagal! Anda berada ' . round($jarak, 2) . ' km dari lokasi. (Maksimal 100m)');
        }
        
        // 4. Cek apakah sudah check-in hari ini
        $sudahPresensi = Presensi::where('id_user', Auth::id())
                                ->whereDate('waktu_masuk', Carbon::today())
                                ->first();
        if ($sudahPresensi) {
            return redirect()->back()->with('error_presensi', 'Anda sudah melakukan check-in hari ini.');
        }

        // 5. Simpan Presensi
        Presensi::create([
            'id_user' => Auth::id(),
            'waktu_masuk' => now(),
        ]);

        return redirect()->back()->with('success', 'Check-in berhasil!');
    }

    /**
     * Proses Check-out Karyawan
     */
    public function checkOut()
    {
        // 1. Cari data presensi hari ini yang belum check-out
        $presensi = Presensi::where('id_user', Auth::id())
                            ->whereDate('waktu_masuk', Carbon::today())
                            ->whereNull('waktu_keluar')
                            ->firstOrFail();
        
        // 2. Update waktu_keluar
        $presensi->update(['waktu_keluar' => now()]);

        return redirect()->back()->with('success', 'Check-out berhasil!');
    }


    /**
     * Helper function untuk menghitung jarak antara 2 titik koordinat (Haversine Formula)
     * Mengembalikan jarak dalam Kilometer (KM)
     */
    private function haversineDistance(array $lokasi1, array $lokasi2): float
    {
        $earthRadius = 6371; // Radius bumi dalam KM

        $latFrom = deg2rad($lokasi1['latitude']);
        $lonFrom = deg2rad($lokasi1['longitude']);
        $latTo = deg2rad($lokasi2['latitude']);
        $lonTo = deg2rad($lokasi2['longitude']);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        
        return $angle * $earthRadius;
    }
}