@extends('layouts.master')

@section('konten')
<div class="container mt-4">
    <h1 class="mb-4">Selamat datang di produk</h1>

    <!-- Tombol Tambah -->
    <a href="/produk/create" class="btn mb-3" style="background-color: #000; color: white; border: none;">
        Tambah Data
    </a>

    <!-- Info Toko -->
    <div class="p-3 mb-3" style="background-color: #1c1c1c; color: white; border-radius: 8px;">
        <b>Nama toko:</b> {{ $datamiz['nama_toko'] }} <br>
        <b>Alamat:</b> {{ $datamiz['alamat'] }} <br>
        <b>No HP:</b> {{ $datamiz['no_hp'] }}
    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="alert alert-primary">{{ session('success') }}</div>
    @endif

    <!-- Card -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Daftar Produk</h5>

            <!-- Form Pencarian -->
            <form class="input-group mb-0" style="width: 350px;" method="GET" action="{{ url('/produk') }}">
                <input type="text" class="form-control" name="keyword"
                       placeholder="Cari data produk"
                       value="{{ $keyword ?? '' }}">
                <button class="btn btn-success" type="submit">Cari</button>
            </form>
        </div>

        <div class="card-body p-0">
            <table class="table table-dark table-striped mb-0">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_produk as $item)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->harga }}</td>
                            <td>{{ $item->deskripsi_produk }}</td>
                            <td>
                                <button type="button" class="btn btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapus{{ $item->id_produk }}">
                                    Hapus
                                </button>
                                <a href="/produk/{{ $item->id_produk }}/edit" class="btn btn-warning btn-sm">Edit</a>
                                <a href="/produk/{{ $item->id_produk }}" class="btn btn-info btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-danger">
                                Tidak ada data dalam tabel
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
@foreach ($data_produk as $item)
    <div class="modal fade" id="hapus{{ $item->id_produk }}"
         data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="/produk/{{ $item->id_produk }}" method="POST" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h1 class="modal-title fs-5">Konfirmasi!!</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    {{ $item->nama_produk }} akan dihapus, apakah anda yakin?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Hapus Data</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
