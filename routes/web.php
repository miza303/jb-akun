<?php

use App\Http\Controllers\ProdukCon;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda', [
        'nama' => 'John Doe',
        'email' => 'miza._ki',
    ]);
});

Route::view('/home', 'home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::get('/home/{id}', function ($id) {
    return view('home', ['nomer'=> $id]);
});

// CRUD Produk
Route::get('/produk',[ProdukCon::class,'index']);
Route::get('/produk/create',[ProdukCon::class,'create']);
Route::post('/produk',[ProdukCon::class,'store']);
Route::get('/produk/{id}',[ProdukCon::class,'show']);
Route::get('/produk/{id}/edit',[ProdukCon::class,'edit']);
Route::put('/produk/{id}',[ProdukCon::class,'update']);
Route::delete('/produk/{id}',[ProdukCon::class,'destroy']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
