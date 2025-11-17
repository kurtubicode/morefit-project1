<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        h1 { font-size: 1.5em; text-align: center; }
        p { text-align: center; font-size: 0.9em; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 0.8em; }
        th { background-color: #f2f2f2; }
        .total { font-weight: bold; font-size: 1.1em; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi Morefit+</h1>
    <p>Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->isoFormat('DD MMM YYYY') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->isoFormat('DD MMM YYYY') }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Paket</th>
                <th>Jumlah</th>
                <th>Metode</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $trx)
                <tr>
                    <td>{{ $trx->tgl_data->isoFormat('DD MMM YYYY, HH:mm') }}</td>
                    <td>{{ $trx->user->username ?? 'User Dihapus' }}</td>
                    <td>{{ $trx->paket->nama_paket ?? 'Paket Dihapus' }}</td>
                    <td>Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($trx->metode_pembayaran) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
            
            <tr class="total">
                <td colspan="3" style="text-align: right;">Total Pendapatan:</td>
                <td colspan="2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>