<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - {{ $item->judul }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .container { width: 100%; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #ec4899; pb: 10px; mb: 20px; }
        .header h2 { color: #ec4899; margin: 0; }
        .info-table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .info-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; color: #555; width: 30%; }
        .total-box { margin-top: 30px; padding: 15px; background: #fff5f8; border-left: 5px solid #ec4899; text-align: right; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>KOS CILADO</h2>
            <p>Jl. Komplek No. 20, Palembang | Telp: +62 896-4633-8876</p>
        </div>

        <h3 style="text-align: center;">BUKTI PEMBAYARAN KOS</h3>

        <table class="info-table">
            <tr>
                <td class="label">ID Transaksi</td>
                <td>#TRX-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">Nama Penghuni</td>
                <td>{{ $item->judul }}</td>
            </tr>
            <tr>
                <td class="label">Nomor Kamar</td>
                <td>Kamar {{ $item->penulis }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Cetak</td>
                <td>{{ date('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Durasi Sewa</td>
                <td>{{ $item->tahun }} Bulan</td>
            </tr>
        </table>

        <div class="total-box">
            <span style="font-size: 14px;">Total Pembayaran:</span><br>
            <strong style="font-size: 24px; color: #ec4899;">Rp {{ number_format($item->tahun * 1500000, 0, ',', '.') }}</strong>
        </div>

        <div class="footer">
            <p>Terima kasih telah mempercayai Kos Cilado sebagai tempat tinggal Anda.<br>Simpan struk ini sebagai bukti pembayaran yang sah.</p>
        </div>
    </div>
</body>
</html>