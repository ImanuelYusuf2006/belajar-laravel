<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    // inisialisasi tabel produk
    protected $table = 'tb_produk';

    // inisialisasi primary key dalam tabel (default id)
    protected $primaryKey = 'id_produk';

    // inisialisasi data yang dapat kita isi
    // protected $filllabel = ['nama_produk', 'harga', 'stok'];

    // inisialisasi data yang tidak dapat kita isi
    protected $guarded = ['id_produk'];

    // pilih salah satu aja antara filllabel dan guarded


}
