<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mkategori extends Model
{
    protected $table = "kategori";
    protected $primaryKey = "id";
    protected $fillable = ["id_kategori","nama_kategori","deskripsi",];
}
