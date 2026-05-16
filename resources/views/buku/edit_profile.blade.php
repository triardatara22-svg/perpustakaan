@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card border-0 shadow-sm p-4" style="border-radius: 25px;">
        
        <div class="text-center mb-4">
            <div class="position-relative d-inline-block">
                <div style="width: 120px; height: 120px; border-radius: 50%; border: 4px solid #ec4899; padding: 5px; background: #fff; overflow: hidden;">
                    {{-- Prioritaskan foto dari storage, jika error/kosong pakai UI-Avatars --}}
                    <img id="preview-foto" 
                         src="{{ Auth::user()->foto ? asset('storage/profile/' . Auth::user()->foto) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=fdf2f8&color=ec4899&size=128' }}" 
                         class="img-fluid rounded-circle" alt="Profile" 
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <label for="input-foto" class="btn btn-dark btn-sm position-absolute bottom-0 start-50 translate-middle-x mb-n2" 
                        style="border-radius: 20px; font-size: 11px; white-space: nowrap; border: 2px solid #fff; cursor: pointer;">
                    📸 Ubah Foto
                </label>
            </div>
            <h3 class="mt-4" style="color:#ec4899; font-weight:bold;">Edit Profil Admin</h3>
        </div>
        
        <form action="{{ route('buku.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- Pastikan name="foto" sama dengan yang ada di Controller --}}
            <input type="file" name="foto" id="input-foto" class="d-none" accept="image/*" onchange="previewImage(this)">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control custom-form" value="{{ Auth::user()->name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email Admin</label>
                    <input type="email" name="email" class="form-control custom-form" value="{{ Auth::user()->email }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nomor HP / WA</label>
                    <input type="text" name="no_hp" class="form-control custom-form" value="{{ Auth::user()->no_hp ?? '0812-3456-7890' }}">
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-bold">Alamat Kos</label>
                    <textarea name="alamat_kos" class="form-control custom-form" rows="1">{{ Auth::user()->alamat_kos ?? 'Jl. Komplek No. 20, Kota Cilado' }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-center mt-3">
                <button type="submit" class="btn btn-pink-action shadow">Simpan Perubahan</button>
                <a href="{{ route('buku.profile') }}" class="btn btn-outline-secondary btn-batal">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-foto').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    .custom-form { border: 1px solid #fbcfe8; padding: 12px; border-radius: 12px !important; transition: 0.3s; }
    .custom-form:focus { border-color: #ec4899; box-shadow: 0 0 0 0.25rem rgba(236, 72, 153, 0.1); outline: none; }
    .btn-pink-action { background:#ec4899; color:white; font-weight:bold; border-radius:15px; padding: 12px 40px; border: none; transition: 0.3s; }
    .btn-pink-action:hover { background: #db2777; transform: translateY(-2px); color: white; }
    .btn-batal { border-radius: 15px; padding: 12px 40px; transition: 0.3s; }
    .btn-batal:hover { background-color: #f8f9fa; transform: translateY(-2px); }
</style>
@endsection