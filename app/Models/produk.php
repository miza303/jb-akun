<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    protected $table = "tb_produk";

    protected $primaryKey = "id_produk";

    //insialisasi data yang boleh di isi
    // protected $fillable = [
    //     'nama_produk',
    //     'harga_produk',
    //     'stok_produk',
    // ];

    //insialisasi data yang tidak boleh di isi,kebalikan $fillable,hanya boleh milih salah satu diantara kedua nya
    protected $guarded =['id_produk'];
}
