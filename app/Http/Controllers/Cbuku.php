<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mbuku;

class Cbuku extends Controllers
{
    public function index()
    {
        $buku = Mbuku::all();
        return view("buku.index", compact("buku"));
    }

    public function add()
    {
        $kategori = \App\Models\Mkategori::all();
        return view("buku.add", compact("kategori"));
    }

    public function save(Request $request)
    {
        $request->validate([
            "id_buku"         => "required|string|unique:buku,id_buku",
            "kode_buku"       => "required|string|unique:buku,kode_buku",
            "judul"           => "required|string|min:3",
            "penulis"         => "required|string",
            "penerbit"        => "required|string",
            "tahun_terbit"    => "required|digits:4",
            "isbn"            => "required|string|unique:buku,isbn",
            "jumlah_total"    => "required|integer|min:1",
            "jumlah_tersedia" => "required|integer|min:0",
            "kategori_id"     => "required|integer|exists:kategori,id",
        ]);

        Mbuku::create([
            'id_buku'         => $request->id_buku,
            'kode_buku'       => $request->kode_buku,
            'judul'           => $request->judul,
            'penulis'         => $request->penulis,
            'penerbit'        => $request->penerbit,
            'tahun_terbit'    => $request->tahun_terbit,
            'isbn'            => $request->isbn,
            'jumlah_total'    => $request->jumlah_total,
            'jumlah_tersedia' => $request->jumlah_tersedia,
            'kategori_id'     => $request->kategori_id,
        ]);

        return redirect()->route("buku.index")->with("Sukses", "Data buku berhasil tersimpan");
    }

    public function edit($id)
    {
        $buku = Mbuku::findOrFail($id);
        $kategori = \App\Models\Mkategori::all();
        return view("buku.edit", compact("buku", "kategori"));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            "judul"           => "required|string|min:3",
            "penulis"         => "required|string",
            "penerbit"        => "required|string",
            "tahun_terbit"    => "required|digits:4",
            "jumlah_total"    => "required|integer|min:1",
            "jumlah_tersedia" => "required|integer|min:0",
            "kategori_id"     => "required|integer|exists:kategori,id",
        ]);

        $buku = Mbuku::findOrFail($id);
        $buku->kode_buku       = $request->kode_buku;
        $buku->judul           = $request->judul;
        $buku->penulis         = $request->penulis;
        $buku->penerbit        = $request->penerbit;
        $buku->tahun_terbit    = $request->tahun_terbit;
        $buku->isbn            = $request->isbn;
        $buku->jumlah_total    = $request->jumlah_total;
        $buku->jumlah_tersedia = $request->jumlah_tersedia;
        $buku->kategori_id     = $request->kategori_id;
        $buku->save();

        return redirect()->route('buku.index')->with('Sukses', 'Data buku berhasil diupdate');
    }

    public function delete($id)
    {
        $buku = Mbuku::findOrFail($id);
        $buku->delete();
        return redirect()->route('buku.index')->with('Sukses', 'Data buku berhasil dihapus');
    }
}
