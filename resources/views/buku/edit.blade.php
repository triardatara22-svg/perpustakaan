@extends('layouts.app')

@section('content')
<h3>Edit Data Penghuni Kos</h3>

<form action="{{ route('buku.update', $buku->id) }}" method="POST">
    @csrf
    <input type="text" name="judul" value="{{ $buku->judul }}" class="form-control mb-2">
    <input type="text" name="penulis" value="{{ $buku->penulis }}" class="form-control mb-2">
    <input type="number" name="tahun" value="{{ $buku->tahun }}" class="form-control mb-2">
    <button class="btn btn-primary">Update</button>
</form>
@endsection