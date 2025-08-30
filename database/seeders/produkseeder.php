<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class produkseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //untuk mengisi data awal pada tabel produk
        DB::table("tb_produk")->insert([[
            'nama_produk' => 'Produk A',
            'harga' => 10000,
            'deskripsi_produk' => 'Deskripsi Produk A',
            'kategori_id' => '2', // Pastikan kategori_id sesuai dengan id kategori yang ada
            'created_at'=>now(), // Optional, if you want to set the created_at timestamp
        ],[
            'nama_produk' => 'Produk b',
            'harga' => 20000,
            'deskripsi_produk' => 'Deskripsi Produk b',
            'kategori_id' => '2', // Pastikan kategori_id sesuai dengan id kategori yang ada
            'created_at'=>now(), // Optional, if you want to set the created_at timestamp
        ],[
            'nama_produk' => 'Produk c',
            'harga' => 30000,
            'deskripsi_produk' => 'Deskripsi Produk c',
            'kategori_id' => '2', // Pastikan kategori_id sesuai dengan id kategori yang ada
            'created_at'=>now(), // Optional, if you want to set the created_at timestamp
        ]]);
    }
    
    
}

