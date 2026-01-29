<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DataProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $produks = Produk::with(['kategori'])->latest()->get();
        return view('adminpage.components.dataProduk.index', [
            'produks' => $produks
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('adminpage.components.dataProduk.create', [
            'kategoris' => $kategoris
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama' => 'required|max:255',
            'harga' => 'required|numeric',
            'berat' => 'required|numeric',
            'stock' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg|file|max:2048',
            'kategori_id' => 'required',
            'tanggal' => 'required',

            'deskripsi' => 'required'
        ]);

        if ($request->file('foto')) {
            $validateData['foto'] = $request->file('foto')->store('fotoProduk', 'public');
        }

        Produk::create($validateData);

        return redirect('/data-produk')->with('berhasil', 'Produk Produk Baru Telah Dibuat!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $produk = Produk::with(['kategori'])->findOrFail($id);
        $kategoris = Kategori::all();
        return view('adminpage.components.dataProduk.edit', [
            'kategoris' => $kategoris,
            'produk' => $produk
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $rules = [
            'nama' => 'required|max:255',
            'harga' => 'required|numeric',
            'berat' => 'required|numeric',
            'stock' => 'required|numeric',
            'kategori_id' => 'required',
            'tanggal' => 'required',
            'deskripsi' => 'required'

        ];

        if ($request->file('foto')) {
            $rules['foto'] = 'required|image|mimes:jpeg,png,jpg|file|max:2048';
        }

        $validateData = $request->validate($rules);

        if ($request->file('foto')) {
            if ($produk->foto) {
                Storage::delete($produk->foto);
            }
            $validateData['foto'] = $request->file('foto')->store('fotoProduk', 'public');
        } else {
            $validateData['foto'] = $produk->foto;
        }

        Produk::where('id', $id)->update($validateData);

        return redirect('/data-produk')->with('berhasil', 'Data Produk Telah Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $produk = Produk::find($id);
        if ($produk->foto) {
            Storage::delete($produk->foto);
        }
        Produk::destroy($id);
        return redirect('/data-produk')->with('berhasil', 'Data Produk Telah Dihapus!');
    }
}
