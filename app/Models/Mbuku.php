<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mbuku extends Model
{
    protected $table = "buku";
    protected $primaryKey = "id";
    protected $fillable = ["id_buku","kode_buku","judul","penulis","penerbit","tahun_terbit","tahun_terbit","isbn","jumlah_total","jumlah_tersedia","kategori_id"];
}
