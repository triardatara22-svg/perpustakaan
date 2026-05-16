@extends('layouts.app') {{-- Pastikan ini sesuai dengan nama file layout utama kamu --}}

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-pink">⚙️ Pengaturan Kos</h2>
</div>

{{-- Alert Sukses --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 15px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
            <h5 class="fw-bold mb-3">Informasi Kos</h5>
            
            <form action="{{ route('buku.setting.update') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Nama Kos</label>
                    <input type="text" name="nama_kos" class="form-control" value="Kos Cilado" style="border-radius: 10px;" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status Penerimaan Tamu</label>
                    <select name="status" class="form-select" style="border-radius: 10px;">
                        {{-- Tambahkan pengecekan agar status yang terpilih sesuai database --}}
                        <option value="1" {{ Auth::user()->status_kos == 1 ? 'selected' : '' }}>
                            Buka (Tersedia Kamar)
                        </option>
                        <option value="0" {{ Auth::user()->status_kos == 0 ? 'selected' : '' }}>
                            Penuh
                        </option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-pink w-100 fw-bold" style="border-radius: 12px; background: #ec4899; color: white;"> 
                    Simpan Perubahan 
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .text-pink { color: #ec4899; }
    .btn-pink:hover {
        background: #db2777 !important;
        transform: translateY(-2px);
        transition: 0.3s;
    }
</style>
@endsection