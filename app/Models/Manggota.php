<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manggota extends Model
{
    protected $table = "anggota";
    protected $primaryKey = "id";
    protected $fillable = ["id_anggota","kode_anggota", "nama", "alamat", "no_hp", "email","tanggal_daftar","status"];
}
