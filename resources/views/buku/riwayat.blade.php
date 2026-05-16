@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card border-0 shadow-sm" style="border-radius: 25px; overflow: hidden;">
        {{-- Header Card --}}
        <div class="card-header border-0 pt-4 pb-3" style="background: linear-gradient(45deg, #ffffff, #fdf2f8);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h4 style="color: #ec4899; font-weight: 800; letter-spacing: -0.5px;">
                        <span class="me-2">🕒</span> Riwayat Pesanan Saya
                    </h4>
                    <p class="text-muted small mb-0">Kelola dan pantau status pendaftaran kos Cilado Anda.</p>
                </div>
                <div class="logo-box" style="font-size: 2rem;">💖</div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background: #fdf2f8; color: #ec4899;">
                        <tr class="text-uppercase small fw-bold" style="letter-spacing: 1px;">
                            <th class="ps-4">No</th>
                            <th>Tanggal Pesan</th>
                            <th>Nama Lengkap</th>
                            <th>Kamar</th>
                            <th>Lama Sewa</th>
                            <th>Total Bayar</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th class="pe-4 text-center">Aksi</th> </tr>
                    </thead>
                    <tbody>
                        @forelse($pesananSaya as $key => $item)
                        @php 
                            $totalHarga = $item->tahun * 1500000; 
                        @endphp
                        <tr style="transition: all 0.3s;">
                            <td class="ps-4 text-muted">{{ $key + 1 }}</td>
                            <td class="small">{{ $item->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="fw-bold" style="color: #475569;">{{ $item->judul }}</span>
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="background: #fdf2f8; color: #db2777; border: 1px solid #f9a8d4;">
                                    Kamar {{ $item->penulis }}
                                </span>
                            </td>
                            <td>{{ $item->tahun }} Bulan</td>
                            <td class="fw-bold" style="color: #db2777;">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($item->bukti_transfer)
                                    <a href="{{ asset('storage/bukti_pembayaran/' . $item->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-light border" style="border-radius: 8px;">
                                        <img src="{{ asset('storage/bukti_pembayaran/' . $item->bukti_transfer) }}" style="width: 25px; height: 25px; object-fit: cover; border-radius: 4px;" class="me-1">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success px-3 py-2" style="border-radius: 10px; font-weight: 600;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
                                </span>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('cetak.struk', $item->id) }}" target="_blank" class="btn btn-sm" style="background: #ec4899; color: white; border-radius: 8px; font-weight: 600; padding: 5px 12px;">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="mb-3" style="font-size: 3rem;">📭</div>
                                <h6 class="text-muted">Belum ada riwayat pesanan ditemukan.</h6>
                                <a href="{{ route('buku.index', ['display' => 'penghuni']) }}" class="btn btn-sm btn-pink mt-2" style="background: #ec4899; color: white; border-radius: 10px;">
                                    Mulai Pesan Sekarang
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Tombol Navigasi --}}
            <div class="mt-4 d-flex justify-content-between align-items-center">
                <a href="{{ route('buku.index', ['display' => 'penghuni']) }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 12px; transition: 0.3s;">
                    ← Kembali ke Form Pesan
                </a>
                <small class="text-muted italic">*Harga sewa standar Rp 1.500.000 / bulan</small>
            </div>
        </div>
    </div>
</div>

<style>
    /* Efek hover pada baris tabel */
    .table-hover tbody tr:hover {
        background-color: #fff5f8 !important;
        transform: translateY(-2px);
    }
    .btn-outline-secondary:hover {
        background-color: #64748b;
        color: white;
    }
    .btn-pink:hover {
        background-color: #db2777 !important;
    }
</style>
@endsection