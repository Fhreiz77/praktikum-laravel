<?php

use App\Http\Controllers\Canggota;
use App\Http\Controllers\Ckategori;
use App\Http\Controllers\Cbuku;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/anggota", [Canggota::class, "index"])->name("anggota.index");
Route::get("/anggota/add", [Canggota::class, "add"])->name("anggota.add");
Route::post("/anggota/save", [Canggota::class, "save"])->name("anggota.save");
Route::get("/anggota/{id}/edit", [Canggota::class, "edit"])->name("anggota.edit");
Route::put("/anggota/{id}/update", [Canggota::class, "update"])->name("anggota.update");
Route::delete("/anggota/{id}/delete", [Canggota::class, "delete"])->name("anggota.delete");

Route::get("/kategori", [Ckategori::class, "index"])->name("kategori.index");
Route::get("/kategori/add", [Ckategori::class, "add"])->name("kategori.add");
Route::post("/kategori/save", [Ckategori::class, "save"])->name("kategori.save");
Route::get("/kategori/{id}/edit", [Ckategori::class, "edit"])->name("kategori.edit");
Route::put("/kategori/{id}/update", [Ckategori::class, "update"])->name("kategori.update");
Route::delete("/kategori/{id}/delete", [Ckategori::class, "delete"])->name("kategori.delete");


Route::get("/buku", [Cbuku::class, "index"])->name("buku.index");
Route::get("/buku/add", [Cbuku::class, "add"])->name("buku.add");
Route::post("/buku/save", [Cbuku::class, "save"])->name("buku.save");
Route::get("/buku/{id}/edit", [Cbuku::class, "edit"])->name("buku.edit");
Route::put("/buku/{id}/update", [Cbuku::class, "update"])->name("buku.update");
Route::delete("/buku/{id}/delete", [Cbuku::class, "delete"])->name("buku.delete");

