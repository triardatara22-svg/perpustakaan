@extends('layouts.app')

@section('content')

<style>
    /* Desain Container Utama */
    .report-container {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #fce4ec;
        margin-bottom: 50px;
    }

    .judul h2 {
        margin: 0;
        font-weight: 800;
        color: #ec4899;
        text-align: center;
        letter-spacing: 2px;
    }

    .line {
        border-top: 3px double #333;
        margin: 15px 0 25px;
    }

    /* Tabel Estetik Pink */
    .table-report {
        width: 100%;
        border-collapse: collapse;
    }

    .table-report th {
        background: #ec4899 !important;
        color: white !important;
        padding: 15px;
        border: 1px solid #d81b60;
        text-transform: uppercase;
    }

    .table-report td {
        padding: 12px;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    /* Tombol Cetak yang Mencolok */
    .btn-cetak-utama {
        background: #ff1493 !important;
        color: white !important;
        font-size: 1.1rem;
        padding: 12px 30px;
        border-radius: 50px;
        transition: 0.3s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .btn-cetak-utama:hover {
        background: #c71585 !important;
        transform: scale(1.05);
        color: white;
    }

    /* CSS Khusus Waktu Print */
    @media print {
        .no-print, .btn, .sidebar, nav, footer, .btn-cetak-utama {
            display: none !important;
        }
        .report-container {
            box-shadow: none !important;
            border: none !important;
        }
        body { background: white !important; }
    }
</style>

<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h3 class="fw-bold text-secondary">Manajemen Laporan</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('cetak.pdf') }}" target="_blank" class="btn-cetak-utama shadow">
                <i class="bi bi-file-earmark-pdf-fill"></i> DOWNLOAD LAPORAN PDF
            </a>
            
            <button onclick="window.print()" class="btn btn-outline-secondary shadow-sm" style="border-radius: 50px; padding: 12px 25px;">
                <i class="bi bi-printer"></i> Print Layar
            </button>
        </div>
    </div>

    <div class="report-container">
        <div class="judul text-center">
            <h2>KOS CILADO</h2>
            <p class="fw-bold text-muted mb-0">LAPORAN TRANSAKSI & DATA PENGHUNI</p>
            <small>Jl. Komplek No. 20, Palembang | Telp: +62 896-4633-8876</small>
        </div>

        <div class="line"></div>

        <div class="table-responsive">
            <table class="table-report">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Durasi</th>
                        <th>Total Bayar</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @forelse($buku as $key => $item)
                    @php 
                        $totalHarga = $item->tahun * 1500000;
                        $grandTotal += $totalHarga;
                    @endphp
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td class="text-start"><strong>{{ $item->judul }}</strong></td>
                        <td>Kamar {{ $item->penulis }}</td>
                        <td>{{ $item->tahun }} Bulan</td>
                        <td class="text-end">Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
                        <td class="no-print">
                            <a href="{{ route('cetak.struk', $item->id) }}" target="_blank" class="btn btn-sm" style="background: #fce4ec; color: #ec4899; border: 1px solid #ec4899; text-decoration: none; border-radius: 5px; padding: 5px 10px;">
                                <i class="bi bi-receipt"></i> Struk PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 text-muted text-center">Belum ada data pendaftaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="total-section mt-4 p-3 rounded-4 text-end" style="background: #fff5f8; border-right: 8px solid #ec4899;">
            <span class="text-muted">Total Pendapatan Kos:</span>
            <h3 class="fw-bold" style="color: #ec4899;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

@endsection