@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 30px; overflow: hidden;">
                {{-- Header Pink --}}
                <div style="background: linear-gradient(90deg, #ec4899, #f472b6); height: 150px;"></div>
                
                <div class="card-body text-center" style="margin-top: -75px; padding-bottom: 40px;">
                    <div class="mb-3">
                        {{-- Foto Profil: Menggunakan object-fit: cover agar tidak gepeng --}}
                        <img src="{{ Auth::user()->foto ? asset('storage/profile/' . Auth::user()->foto) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=fdf2f8&color=ec4899&size=150' }}" 
                             alt="Admin Profile" 
                             style="width: 150px; height: 150px; border-radius: 50%; border: 5px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); background: white; object-fit: cover;">
                    </div>

                    <h2 style="color: #ec4899; font-weight: bold;">{{ Auth::user()->name }}</h2>
                    <p class="text-muted">Administrator Utama Kos Cilado</p>

                    <hr class="my-4" style="opacity: 0.1;">

                    <div class="row text-start px-4">
                        <div class="col-md-4 mb-3">
                            <label class="small text-muted d-block">Email Admin</label>
                            <span class="fw-bold">{{ Auth::user()->email }}</span>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="small text-muted d-block">Nomor HP / WA</label>
                            {{-- Mengambil data asli dari database --}}
                            <span class="fw-bold">{{ Auth::user()->no_hp ?? '-' }}</span>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="small text-muted d-block">Status Akun</label>
                            <span class="fw-bold text-success">Aktif</span>
                        </div>
                        <div class="col-md-12">
                            <label class="small text-muted d-block">Alamat Kos</label>
                            {{-- Mengambil data asli dari database --}}
                            <span class="fw-bold">{{ Auth::user()->alamat_kos ?? 'Alamat belum diatur' }}</span>
                        </div>
                    </div>

                    <div class="mx-4 mt-4 p-4 rounded-4" style="background: #fff1f2; border: 1px dashed #ec4899;">
                        <h5 class="text-muted mb-2">Total Pendapatan Terkumpul</h5>
                        <h1 style="color: #db2777; font-weight: bold;">
                            Rp {{ number_format($totalUang ?? 0, 0, ',', '.') }}
                        </h1>
                        <small class="text-secondary">*Total dari seluruh penghuni yang terdaftar</small>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('buku.profile.edit') }}" class="btn shadow-sm" 
                           style="background: #ec4899; color: white; border-radius: 15px; padding: 10px 30px; font-weight: bold; text-decoration: none; transition: 0.3s;">
                            Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn:hover {
        background: #db2777 !important;
        transform: translateY(-2px);
    }
</style>
@endsection