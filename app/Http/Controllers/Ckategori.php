<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mkategori;

class Ckategori extends Controllers
{
    public function index() {
        $kategori = Mkategori::all();
        return view("kategori.index", compact("kategori"));
    }

    public function add() {
        return view("kategori.add");
    }

    public function save(Request $request) {
        $request->validate([
            "id_kategori" => "required|string|unique:kategori,id_kategori",
            "nama_kategori" => "required|string|unique:kategori,nama_kategori",
            "deskripsi"     => "required|string",
        ]);

        Mkategori::create([
            'id_kategori' => $request->id_kategori,
            'nama_kategori' => $request->nama_kategori,
            'deskripsi'     => $request->deskripsi,
        ]);

        return redirect()->route("kategori.index")->with("Sukses", "Data berhasil tersimpan");
    }

    public function edit($id) {
        $kategori = Mkategori::findOrFail($id);
        return view("kategori.edit", compact("kategori"));
    }

    public function update(Request $request, $id) {
        $request->validate([
            "nama_kategori" => "required|string",
            "deskripsi"     => "required|string",
        ]);

        $kategori = Mkategori::findOrFail($id);
        $kategori->id_kategori = $request->id_kategori;
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->deskripsi     = $request->deskripsi;
        $kategori->save();

        return redirect()->route('kategori.index')->with('Sukses', 'Data berhasil diupdate');
    }

    public function delete($id) {
        $kategori = Mkategori::findOrFail($id);
        $kategori->delete();
        return redirect()->route('kategori.index')->with('Sukses', 'Data berhasil dihapus');
    }
}
