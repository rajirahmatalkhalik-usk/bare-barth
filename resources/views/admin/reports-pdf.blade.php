<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan BARE BARTH</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 11px;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            width: 33.33%;
        }
        .summary-table h3 {
            margin: 0 0 5px 0;
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        .summary-table span {
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #000;
            color: #fff;
            padding: 10px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .data-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .data-table tfoot td {
            font-weight: bold;
            background-color: #eee;
            border-top: 2px solid #000;
            font-size: 12px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>Laporan Penjualan BARE BARTH</h1>
        <p>Dicetak pada: {{ date('d F Y, H:i') }}</p>
    </div>

    <!-- Ringkasan -->
    <table class="summary-table">
        <tr>
            <td>
                <h3>Total Pendapatan</h3>
                <span>Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</span>
            </td>
            <td>
                <h3>Pendapatan Bulan Ini</h3>
                <span>Rp {{ number_format($revenueThisMonth ?? 0, 0, ',', '.') }}</span>
            </td>
            <td>
                <h3>Total Transaksi Sukses</h3>
                <span>{{ $totalTransactions ?? 0 }}</span>
            </td>
        </tr>
    </table>

    <!-- Tabel Transaksi -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Tanggal</th>
                <th width="15%">Order ID</th>
                <th width="30%">Pembeli</th>
                <th width="30%" style="text-align: right;">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($successfulOrders as $index => $order)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->user->name ?? 'User Dihapus' }}</td>
                <td style="text-align: right;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Belum ada transaksi sukses.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align: right;">Total Keseluruhan</td>
                <td style="text-align: right;">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh Sistem Manajemen BARE BARTH.</p>
    </div>

</body>
</html>
