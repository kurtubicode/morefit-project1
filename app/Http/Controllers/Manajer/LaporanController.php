<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi; // <-- Import
use Carbon\Carbon; // <-- Import
use App\Models\Presensi;
use App\Models\Pelanggan;
use App\Models\Pt;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan transaksi dengan filter tanggal.
     */
    public function laporanTransaksi(Request $request)
    {
        // 1. Tentukan tanggal default (misal: 30 hari terakhir)
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->subDays(30)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->toDateString());

        // 2. Buat query dasar
        $query = Transaksi::with(['user', 'paket'])
            ->whereDate('tgl_data', '>=', $tanggalMulai)
            ->whereDate('tgl_data', '<=', $tanggalSelesai);

        // 3. Ambil data transaksi yang sudah difilter
        $transaksis = $query->orderBy('tgl_data', 'desc')->get();

        // 4. Hitung total untuk summary
        $totalPendapatan = $transaksis->sum('jumlah');
        $totalTransaksi = $transaksis->count();

        // 5. Kirim data ke view
        return view('manajer.laporan.transaksi', [
            'transaksis' => $transaksis,
            'totalPendapatan' => $totalPendapatan,
            'totalTransaksi' => $totalTransaksi,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }
    public function laporanPresensi(Request $request)
    {
        // 1. Tentukan tanggal default (misal: 7 hari terakhir)
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->subDays(7)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->toDateString());

        // 2. Buat query dasar
        $presensis = Presensi::with('user')
            ->whereDate('waktu_masuk', '>=', $tanggalMulai)
            ->whereDate('waktu_masuk', '<=', $tanggalSelesai)
            // Hanya ambil presensi milik Kasir atau PT
            ->whereHas('user', function ($query) {
                $query->whereIn('jabatan', ['kasir', 'pt']);
            })
            ->orderBy('waktu_masuk', 'desc')
            ->get();

        // 3. Kirim data ke view
        return view('manajer.laporan.presensi', [
            'presensis' => $presensis,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }

    public function laporanPelanggan(Request $request)
    {
        // 1. Tentukan tanggal default (misal: 30 hari terakhir)
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->subDays(30)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->toDateString());

        // 2. Buat query dasar
        $pelanggans = Pelanggan::with('user')
            // Filter berdasarkan tanggal bergabung
            ->whereDate('tgl_bergabung', '>=', $tanggalMulai)
            ->whereDate('tgl_bergabung', '<=', $tanggalSelesai)
            ->orderBy('tgl_bergabung', 'desc')
            ->get();

        // 3. Hitung total pelanggan baru
        $totalPelangganBaru = $pelanggans->count();

        // 4. Kirim data ke view
        return view('manajer.laporan.pelanggan', [
            'pelanggans' => $pelanggans,
            'totalPelangganBaru' => $totalPelangganBaru,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }
    public function laporanKinerjaPt(Request $request)
    {
        // 1. Tentukan tanggal default (misal: 30 hari terakhir)
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->subDays(30)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->toDateString());

        // 2. Query PT dan hitung riwayat latihan mereka (Sesi Selesai)
        // Kita gunakan 'withCount' untuk PBO yang efisien
        $pts = Pt::with('user')
            ->withCount(['riwayatLatihan' => function ($query) use ($tanggalMulai, $tanggalSelesai) {
                // Filter riwayat latihan berdasarkan rentang tanggal
                $query->whereBetween('tgl_latihan', [$tanggalMulai . " 00:00:00", $tanggalSelesai . " 23:59:59"]);
            }])
            ->get();

        // 3. Kirim data ke view
        return view('manajer.laporan.kinerja_pt', [
            'pts' => $pts,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }

    public function unduhLaporanTransaksi(Request $request)
    {
        // 1. Ambil data (logika yang sama persis dgn method laporanTransaksi)
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::now()->subDays(30)->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::now()->toDateString());

        $query = Transaksi::with(['user', 'paket'])
            ->whereDate('tgl_data', '>=', $tanggalMulai)
            ->whereDate('tgl_data', '<=', $tanggalSelesai);

        $transaksis = $query->orderBy('tgl_data', 'desc')->get();
        $totalPendapatan = $transaksis->sum('jumlah');

        // 2. Siapkan data untuk dikirim ke view PDF
        $data = [
            'transaksis' => $transaksis,
            'totalPendapatan' => $totalPendapatan,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ];

        // 3. Buat PDF
        $pdf = Pdf::loadView('manajer.laporan.transaksi_pdf', $data);

        // 4. Buat nama file yang dinamis
        $namaFile = 'laporan-transaksi-' . $tanggalMulai . '-sd-' . $tanggalSelesai . '.pdf';

        // 5. Kembalikan sebagai download
        return $pdf->download($namaFile);
    }
}
