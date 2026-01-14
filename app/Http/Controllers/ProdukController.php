<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $toko = [
            'nama_toko' => 'Makmur Jaya Abadi',
            'alamat' => 'Bondowoso, Jawa Timur',
            'type' => 'Ruko'
        ];

        $search = $request->keyword;

        $produk = produk::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%")->orWhere('deskripsi_produk', 'like', "%{$search}%");
        })
            ->join('tb_kategori', 'tb_produk.kategori_id', '=', 'tb_kategori.id_kategori')
            ->get(); //query untuk mengambil semua data yang berada di tb_produk
        // $queryBuilder = DB::table('tb_produk')->get(); // query untuk mengambi semua data yang berada di tabel produk
        // dd($data); untuk debug query


        // kalo eloquet nanti yang ditampilin lebih banyak (semua data)
        // kalo queryBuilder itu yang ditampilin pure apa yang kita input nanti ke databasenya
        // dd($queryBuilder);
        return view('pages.produk.show', [
            'data_toko' => $toko,
            'data_produk' => $produk
        ]);
    }

    public function create()
    {
        $data_kategori = kategori::get();
        return view('pages.produk.add', [
            'data' => $data_kategori
        ]);
    }

    public function store(Request $request)
    {

        // validasi
        $request->validate([
            'nama_produk' => 'required|min:8', // nama produk wajib diisi
            'harga_produk' => 'required', // harga produk wajib diisi
            'deskripsi' => 'required', // deskripsi wajib diisi
            'stok' => 'required', // stok wajib diisi
            'kategori' => 'required', // kategori wajib diisi
            'gambar' => 'required|image|mimes:jpg, png, jpeg|max:2000,' // gambar wajib diisi
        ], [
            'nama_produk.min' => 'Nama Produk minimal 8 karakter',
            'nama_produk.max' => 'Nama Produk maksimal 12 karakter',
            'harga_produk.required' => 'Inputan harga Produk wajib diisi',
            'deskripsi.required' => 'Inputan deskripsi Produk wajib diisi',
            'gambar.mimes' => 'gambar hanya boleh dengan format jpg, png, jpeg'
        ]);

        $namaFile = Str::random(5) . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('gambar_produk'), $namaFile);

        // menambahkan data ke tb_produk
        // DB::table('tb_produk)->insert([]); -> query builder

        //eloquet (query tambah data)
        produk::create([
            'kode_produk' => Str::random(5),
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi,
            'kategori_id' => $request->kategori,
            'stok' => $request->stok,
            'gambar' => $namaFile
        ]);
        // setelah data berhasil di tambah, akan mengarah ke halaman /product dan memberikan notif berhasil menambahkakn data
        return redirect('/product')->with('message', 'berhasil menambahkan data');
    }

    public function show($id)
    {
        // query atau perintah untuk mengambil data
        // findOrFail kalo semisal id data tidak ada di databasenya, maka akan return 404 sedangkan kalo find saja maka akan return null
        // eloquent or
        $data = produk::findOrFail($id);

        //query builder
        // DB::table('tb_produk')->where('id_produk', $id)->firstOrFail();

        return view('/pages.produk.detail', [
            'produk' => $data
        ]);
    }

    public function edit($id)
    {
        // mengambil 1 data spesifik dari id yang dikirimkan dari parameter
        $data = produk::findOrFail($id);
        $data_kategori = kategori::get();

        return view('pages.produk.edit', [
            'data' => $data,
            'kategori' => $data_kategori
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|min:8',
            'harga_produk' => 'required',
            'deskripsi' => 'required',
            'stok' => 'required',
            'kategori' => 'required',
            'gambar' => 'image|mimes:jpg,png,jpeg|max:2000'
        ]);

        if ($request->hasFile('gambar')) {
            $namaFile = Str::random(5) . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('gambar_produk'), $namaFile);
        } else {
            $data_lama = Produk::findOrFail($id);
            $namaFile = $data_lama->gambar;
        }

        produk::where('id_produk', $id)->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi,
            'stok' => $request->stok,
            'kategori_id' => $request->kategori,
            'gambar' => $namaFile
        ]);


        return redirect('/product')->with('message', 'berhasil mengupdate data');
    }

    public function destroy($id)
    {
        // query untuk menghapus data di database
        // cari data berdasarkan ID, lalu hapus data tersebut
        produk::findOrFail($id)->delete();

        return redirect('/product')->with('message', 'berhasil menghapus data');
    }
}
