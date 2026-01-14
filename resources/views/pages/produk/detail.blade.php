@extends('layouts.master')

@section('konten')
    <h1>Detail Produk</h1>
    <hr>
    <div class="card">
        <div class="card-header">
            Detail Produk
        </div>

        <div class="card-body">
            @if ($produk->gambar == null)
                <p>Gambar tidak ada</p>                
            @else
                <img src="{{asset('gambar_produk/'.$produk->gambar)}}" class="img-fluid" width="300" alt="...">
            @endif
            <p>Nama Produk : {{$produk->nama_produk}}</p>
            <p>Harga Produk : Rp. {{$produk->harga}}</p>
            <p>Deskripsi : {{$produk->deskripsi_produk}}</p>
            <p>Kategori : Barang Elektronik</p>
            <p>Stok : Tersedia 3</p>
            <a href="/product" class="btn btn-primary">Kembali Ke Produk</a>
        </div>
    </div>
@endsection
