<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // syntax dibawah untuk membuat tabel produk
        Schema::create('tb_produk', function (Blueprint $table) {
            $table->id('id_produk'); //default : Id dan dijadikan sebagai primary key
            $table->string('kode_produk')->unique();
            $table->string('nama_produk', 150); // length default 255 dari laravel
            $table->bigInteger('harga');
            $table->text('deskripsi_produk');
            $table->integer('stok');
            $table->unsignedBigInteger('kategori_id');
            $table->string('gambar')->nullable();
            $table->timestamps();

            // relasi antar tabel
            // FOREIGN KEY (kategori_id) REFERENCES tb_kategori(id_kategori) ON DELETE CASCADE ON UPDATE CASCADE
            $table->foreign('kategori_id')->references('id_kategori')->on('tb_kategori')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
