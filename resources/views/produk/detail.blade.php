@extends('layouts.master')

@section('konten')
<div class="container mt-4">
    <h1 class="mb-4">Selamat datang di detail produk</h1>

    <div class="card">
        <div class="card-header">
            Detail Produk
        </div>
        <div class="card-body">
            <img src="https://placehold.co/600x400" class="img-fluid" alt="...">
            <p>Nama produk : {{$produk->nama_produk}}</p>
            <p>harga : Rp.{{$produk->harga}}</p>
            <p>Deskripsi : {{$produk->deskripsi_produk}}</p>
            <p>kategori : Akun Gacorr</p>
            <p>Stok : 5</p>
            <a href="/produk" type="button" class="btn btn-dark">kembali</button>

    </div>
</div>
@endsection
