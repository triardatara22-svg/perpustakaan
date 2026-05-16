@extends('layouts.app')

@section('content')

@php
    // PERBAIKAN LOGIKA:
    // 1. Jika ada parameter ?display=penghuni di URL, MAKA tampilkan view penghuni (untuk siapa pun, termasuk admin).
    // 2. Jika login sebagai penghuni (Bukan Admin), MAKA wajib tampilkan view penghuni.
    $isPenghuniView = (request()->get('display') === 'penghuni' || (Auth::check() && trim(strtolower(Auth::user()->role)) !== 'admin'));
@endphp

<h3 class="mb-4" style="color:#ec4899; font-weight:bold;">🏠 Manajemen Kos Cilado</h3>

<div class="container-fluid p-0">
    
    {{-- JIKA KONDISI PENGHUNI TERPENUHI (Klik menu Pesan Kos atau Role Penghuni) --}}
    @if($isPenghuniView)
        
        {{-- VIEW UNTUK PENGHUNI (FORMULIR PEMESANAN) --}}
        <div id="user-view">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 25px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="m-0" style="color:#ec4899; font-weight: bold;">✍️ Dashboard Penghuni - Formulir Pemesanan</h4>
                    @if($statusKos == 0)
                        <span class="badge bg-danger px-3 py-2" style="border-radius: 10px;">Status: Kos Penuh</span>
                    @else
                        <span class="badge bg-success px-3 py-2" style="border-radius: 10px;">Status: Tersedia</span>
                    @endif
                </div>
                
                <form action="{{ route('buku.tambah') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="judul" id="u_nama" class="form-control mb-3 custom-form" placeholder="Input nama sesuai KTP" required {{ $statusKos == 0 ? 'disabled' : '' }}>
                            
                            <label class="form-label fw-bold">Jenis Kelamin</label>
                            <select id="u_jk" class="form-select mb-3 custom-form" {{ $statusKos == 0 ? 'disabled' : '' }}>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>

                            <label class="form-label fw-bold">Harga Per Bulan (Rp)</label>
                            <input type="number" id="u_harga" value="1500000" class="form-control mb-3 custom-form" oninput="hitungOtomatis()" {{ $statusKos == 0 ? 'disabled' : '' }}>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Lama Sewa (Bulan)</label>
                            <input type="number" name="tahun" id="u_lama" class="form-control mb-3 custom-form" placeholder="Berapa bulan?" oninput="hitungOtomatis()" required {{ $statusKos == 0 ? 'disabled' : '' }}>

                            <label class="form-label fw-bold">Nomor Kamar</label>
                            <input type="text" name="penulis" class="form-control mb-3 custom-form" placeholder="Masukkan nomor kamar" required {{ $statusKos == 0 ? 'disabled' : '' }}>

                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <input type="date" id="u_tgl_masuk" class="form-control mb-3 custom-form" onchange="hitungOtomatis()" {{ $statusKos == 0 ? 'disabled' : '' }}>

                            <label class="form-label fw-bold">Tanggal Keluar (Otomatis)</label>
                            <input type="text" id="u_tgl_keluar" class="form-control mb-3 bg-light custom-form" readonly placeholder="Terisi otomatis">
                        </div>
                    </div>

                    <div class="p-4 mb-4" style="background: #fff1f2; border-radius: 18px; border: 1px dashed #ec4899;">
                        <div class="row align-items-center text-center text-md-start">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h5 class="m-0" style="color: #db2777;">Total Bayar: <span id="u_total" class="fw-bold text-dark">Rp 0</span></h5>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <label class="small fw-bold d-block mb-1 text-secondary">Upload Bukti Transfer:</label>
                                <input type="file" name="bukti_transfer" class="form-control form-control-sm shadow-sm" style="border-radius:10px;" {{ $statusKos == 0 ? 'disabled' : '' }}>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if($statusKos == 0)
                            <button type="button" class="btn btn-secondary shadow" style="flex: 2; border-radius:15px; padding: 12px 30px; cursor: not-allowed;" disabled>
                                🚫 Maaf, Kamar Sudah Penuh
                            </button>
                        @else
                            <button type="submit" class="btn btn-pink-action shadow" style="flex: 2;">Pesan Sekarang</button>
                        @endif

                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()" style="border-radius:15px; padding: 12px 20px;">Reset</button>
                        <a href="https://wa.me/628123456789" target="_blank" class="btn shadow-sm" style="background:#25d366; color:white; font-weight:bold; border-radius:15px; padding: 12px 20px;">
                           Hubungi Admin WA
                        </a>
                    </div>
                </form>
            </div>
        </div>

    @else
        
        {{-- VIEW UNTUK ADMIN (TABEL DATA) --}}
        <div id="admin-view">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="p-4 text-white shadow-sm" style="background: linear-gradient(90deg,#f9a8d4,#ec4899); border-radius: 25px;">
                        <h5 class="mb-3 fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Data Penghuni</h5>
                        <form action="{{ route('buku.tambah') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="small fw-bold">Nama Penghuni</label>
                                    <input type="text" name="judul" class="form-control border-0 shadow-sm" placeholder="Masukkan Nama" required style="border-radius:12px;">
                                </div>
                                <div class="col-md-3">
                                    <label class="small fw-bold">Nomor Kamar</label>
                                    <input type="text" name="penulis" class="form-control border-0 shadow-sm" placeholder="Contoh: 07" required style="border-radius:12px;">
                                </div>
                                <div class="col-md-3">
                                    <label class="small fw-bold">Lama Sewa (Bulan)</label>
                                    <input type="number" name="tahun" class="form-control border-0 shadow-sm" placeholder="Jumlah Bulan" required style="border-radius:12px;">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    @if($statusKos == 0)
                                        <button type="button" class="btn w-100 shadow disabled" style="background:#e2e8f0; color:#64748b; font-weight:bold; border-radius:12px; height: 45px; cursor: not-allowed;">Penuh</button>
                                    @else
                                        <button type="submit" class="btn w-100 shadow" style="background:white; color:#ec4899; font-weight:bold; border-radius:12px; height: 45px;">Tambah</button>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-responsive shadow-sm rounded-4 bg-white p-3 border">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#fce4ec; color:#ec4899;">
                        <tr>
                            <th class="border-0 px-3 py-3">No</th>
                            <th class="border-0 py-3">Nama Penghuni</th>
                            <th class="border-0 py-3">Kamar</th>
                            <th class="border-0 py-3">Lama Sewa</th>
                            <th class="border-0 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buku as $key => $item)
                        <tr>
                            <td class="px-3">{{ $key+1 }}</td>
                            <td><strong>{{ $item->judul }}</strong></td>
                            <td><span class="badge rounded-pill bg-light text-dark border px-3">Kamar {{ $item->penulis }}</span></td>
                            <td><span class="badge bg-soft-pink">{{ $item->tahun }} bulan</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-sm shadow-sm" style="background:#fbbf24; color:white; border-radius:8px;">Edit</a>
                                    <a href="{{ route('buku.hapus', $item->id) }}" onclick="return confirm('Yakin ingin menghapus {{ $item->judul }}?')" class="btn btn-sm shadow-sm" style="background:#f87171; color:white; border-radius:8px;">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @endif

</div>

<style>
    .bg-soft-pink { background:#f9a8d4; color:white; padding:6px 14px; border-radius:12px; font-size: 0.85rem; font-weight: 500; }
    .custom-form { border-radius:12px; border: 1px solid #fbcfe8; padding: 12px; transition: 0.3s; }
    .custom-form:focus { border-color: #ec4899; box-shadow: 0 0 0 0.25rem rgba(236, 72, 153, 0.1); }
    .btn-pink-action { background:#ec4899; color:white; font-weight:bold; border-radius:15px; padding: 12px 30px; border: none; transition: 0.3s; }
    .btn-pink-action:hover { background: #db2777; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(236, 72, 153, 0.3); }
</style>

<script>
    function hitungOtomatis() {
        const harga = parseInt(document.getElementById('u_harga').value) || 0;
        const lama = parseInt(document.getElementById('u_lama').value) || 0;
        const tglMasukInput = document.getElementById('u_tgl_masuk').value;
        const totalDisplay = document.getElementById('u_total');
        const tglKeluarDisplay = document.getElementById('u_tgl_keluar');

        totalDisplay.innerText = 'Rp ' + (harga * lama).toLocaleString('id-ID');

        if (tglMasukInput && lama > 0) {
            let tglKeluar = new Date(tglMasukInput);
            tglKeluar.setMonth(tglKeluar.getMonth() + lama);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            tglKeluarDisplay.value = tglKeluar.toLocaleDateString('id-ID', options);
        } else {
            tglKeluarDisplay.value = '';
        }
    }

    function resetForm() {
        document.getElementById('u_nama').value = '';
        document.getElementById('u_lama').value = '';
        document.getElementById('u_tgl_masuk').value = '';
        document.getElementById('u_tgl_keluar').value = '';
        document.getElementById('u_total').innerText = 'Rp 0';
        document.getElementById('u_harga').value = 1500000;
    }
</script>

@endsection