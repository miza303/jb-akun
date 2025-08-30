<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class kategoriseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("tb_kategori")->insert([[
            'nama_kategori' => 'Kategori A',
            'deskripsi_kategori' => 'Deskripsi Kategori A',
            'created_at'=>now(), // Optional, if you want to set the created_at timestamp
        ],[
            'nama_kategori' => 'Kategori b',
            'deskripsi_kategori' => 'Deskripsi Kategori b',
            'created_at'=>now(), // Optional, if you want to set the created_at timestamp
        ]]);

    }
}
