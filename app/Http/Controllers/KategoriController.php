<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $toko = [
            'nama_toko' => 'Makmur Jaya Abadi',
            'alamat' => 'Bondowoso, Jawa Timur',
            'type' => 'Ruko'
        ];

        $search = $request->keyword;

        $kategori = Kategori::when($search, function ($query, $search) {
            return $query->where('nama_kategori', 'like', "%{$search}%") ->orWhere('deskripsi', 'like', "%{$search}%");
        })->get();

        return view('pages.kategori.show', [
            'data_toko' => $toko,
            'data_kategori' => $kategori
        ]);
    }

    public function create()
    {
        return view('pages.kategori.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|min:5'
        ], [
            'nama_kategori.required' => 'Inputan nama kategori wajib diisi',
            'nama_kategori.min' => 'Nama kategori minimal 5 karakter'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/kategori')->with('pesan', 'Data kategori berhasil ditambahkan');
    }

    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('pages.kategori.detail', [
            'kategori' => $kategori
        ]);
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('pages.kategori.edit', [
            'kategori' => $kategori     // penting! nama variabel harus 'kategori'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|min:5'
        ], [
            'nama_kategori.required' => 'Inputan nama kategori wajib diisi',
            'nama_kategori.min' => 'Nama kategori minimal 5 karakter'
        ]);

        Kategori::where('id_kategori', $id)->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/kategori')->with('pesan', 'Data kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();

        return redirect('/kategori')->with('pesan', 'Data kategori berhasil dihapus');
    }
}
