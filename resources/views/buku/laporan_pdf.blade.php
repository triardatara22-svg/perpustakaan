<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Kos Cilado</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #ffc0cb; } /* Warna pink sesuai tema kamu */
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Pesanan Kos Cilado</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Kamar</th>
                <th>Lama Sewa</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $item)
            <tr>
                <td>{{ $item->created_at->format('d M Y') }}</td>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ $item->kamar }}</td>
                <td>{{ $item->lama_sewa }}</td>
                <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>