<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Manggota;

class Canggota extends Controllers
{
    public function index() {
        $anggota = Manggota::all();
        return view("anggota.index", compact("anggota"));
    }

    public function add() {
        return view("anggota.add");
    }

    public function save(Request $request) {
       $request->validate([
        "id_anggota"     => "required|string|unique:anggota,id_anggota",
        "kode_anggota"   => "required|string|unique:anggota,kode_anggota",
        "nama"           => "required|string|min:3",
        "alamat"         => "required|string",
        "no_hp"          => "required|string|max:20",
        "email"          => "required|email",
        "tanggal_daftar" => "required|date",
        "status"         => "required|in:aktif,nonaktif",
        ]);

       Manggota::create([
        'id_anggota'     => $request->id_anggota,
        'kode_anggota'   => $request->kode_anggota,
        'nama'           => $request->nama,
        'alamat'         => $request->alamat,
        'no_hp'          => $request->no_hp,
        'email'          => $request->email,
        'tanggal_daftar' => $request->tanggal_daftar,
        'status'         => $request->status,
    ]);

        return redirect()->route("anggota.index")->with("Sukses");
    }

    public function edit($id) {
        $anggota = Manggota::FindOrFail($id);
        return view("anggota.edit", compact("anggota"));
    }

    public function update(Request $request, $id) {
        // $request->validate([
        //     'nama'  => 'required|regex:/^[\pL\s]+$/u',
        //     'id'

        // ]);

        $anggota = Manggota::FindorFail($id);

        $anggota->id_anggota = $request->id_anggota;
        $anggota->nama = $request->nama;
        $anggota->alamat = $request->alamat;
        $anggota->no_hp = $request->no_hp;
        $anggota->email = $request->email;
        $anggota->tanggal_daftar = $request->tanggal_daftar;
        $anggota->status = $request->status;
        $anggota->save();

        return redirect()->route('anggota.index')->with('Sukses', 'Berhasil tersimpan');

    }

    public function delete($id) {
        $anggota = Manggota::FindOrFail($id);
        $anggota->delete();
        return redirect()->route('anggota.index')->with('Sukses', 'Data anggota berhasil dihapus');
    }
}
