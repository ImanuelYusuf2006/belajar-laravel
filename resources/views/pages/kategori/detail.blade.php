@extends('layouts.master')

@section('konten')
    <h1>Detail Produk</h1>
    <hr>
    <div class="card">
        <div class="card-header">
            Detail Produk
        </div>

        <div class="card-body">
            <img src="https://placehold.co/600x400" class="img-fluid" alt="...">
            <p>Nama Produk : {{$kategori->nama_kategori}}</p>
            <p>Harga Produk : {{$kategori->deskripsi}}</p>
            <a href="/kategori" class="btn btn-primary">Kembali Ke Produk</a>
        </div>
    </div>
@endsection
