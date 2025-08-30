<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produk;
use Illuminate\Support\Facades\DB;


class produkcon
{

         public function index(Request $request)
    {
        // Data toko dummy
        $datamiz = [
            "nama_toko"=> "mizastore",
            "alamat"=> "jl. raya no 1",
            "no_hp"=> "08123456789",
        ];

        // Ambil keyword dari form search
        $search = $request->keyword;

        // Query produk dengan filter pencarian
        $data_produk = Produk::when($search, function($query, $search){
            $query->where("nama_produk","like","%{$search}%")
                  ->orWhere("deskripsi_produk","like","%{$search}%");
        })->get();//untuk mengambil semua data dari tabel tb_produk
        // $queryBuilder = DB::table("tb_produk")->get(); //untuk mengambil semua data dari tabel tb_produk menggunakan query builder
        return view('produk.show', [
            'datamiz' => $datamiz,
            'data_produk' => $data_produk,
        ]);
    }
    public function create()
    {
        return view('produk.add');
    }

    public function store(Request $request){
        $request->validate([
            'nama_produk' => 'required|min:4|max:15',//nama produk harus diisi,min:4 di sebut validation kalo di laravel
            'harga' => 'required',//dan ada banyak validasi lain yang bisa digunakan
            'deskripsi_produk'=> 'required',
        ]);

        produk::create([
            'nama_produk'        => $request->nama_produk,
            'harga'              => $request->harga,
            'deskripsi_produk'   => $request->deskripsi_produk,
            'kategori_id' => 1
        ]);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');

    }

    public function show($id)
    {
        $data = produk::findOrFail($id); // Mengambil data produk berdasarkan ID
        // DB::table('tb_produk')->where('id_produk', $id)->firstOrFail();
        return view('produk.detail', [
            'produk' => $data
        ]);
    }
    public function edit($id)
    {
        $data = produk::findOrFail($id);
        return view('produk.edit', [
            'data' => $data
        ]);
    }
    public function update($id, Request $request)
{
    // validasi
    $request->validate([
        'nama_produk'   => 'required|min:8|max:100', // nama produk wajib diisi, minimal 8 huruf, maksimal 12 huruf
        'harga'  => 'required',              // harga produk wajib diisi
        'deskripsi_produk'     => 'required',              // deskripsi wajib diisi
    ], [
        // pesan error khusus
        'nama_produk.min'      => 'Nama produk minimal 8 karakter',
        'nama_produk.max'      => 'Nama produk maksimal 100 karakter',
        'nama_produk.required' => 'Inputan nama produk wajib diisi',
        'harga.required'=> 'Inputan harga produk wajib diisi',
        'deskripsi_produk.required'   => 'Inputan deskripsi produk wajib diisi',
    ]);
    produk::where('id_produk', $id)->update([
        'nama_produk'        => $request->nama_produk,
        'harga'              => $request->harga,
        'deskripsi_produk'   => $request->deskripsi_produk,
    ]);
    return redirect('/produk')->with('success', 'Produk berhasil diupdate!');
}
    public function destroy($id)
    {
       produk::findOrFail($id)->delete();
       return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}
