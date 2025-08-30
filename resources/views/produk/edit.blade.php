@extends('layouts.master')
@section('konten')
<div class="card">
    <div class="card-header">Update data produk</div>
    <div class="card-body">
    <form action="/produk/{{$data->id_produk}}" method="POST">
        @method('PUT')
<!-- untuk mengupdate data -->
        @csrf
            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label class="form-label">Nama produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="{{$data->nama_produk }}" >

                        @error('nama_produk')<!-- untuk menampilkan pesan error -->
                        <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                        <label class="form-label">Harga produk</label>
                        <input type="number" name="harga" class="form-control" value="{{ $data->harga }}"  >

                        @error('harga')<!-- untuk menampilkan pesan error -->
                        <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating" >
                        <textarea class="form-control" name="deskripsi_produk" placeholder="Leave a comment here" style="height: 100px">{{$data->deskripsi_produk}}</textarea>
                        <label >Deksripsi produk</label>

                        @error('deskripsi_produk')<!-- untuk menampilkan pesan error -->
                        <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-12 mt-3">
                    <button type="submit" class="btn btn-primary">Update data</button>
                </div>
            </div>
    </form>

    </div>

</div>
@endsection
