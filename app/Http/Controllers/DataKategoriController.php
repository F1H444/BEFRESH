<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Support\Str;

class DataKategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kategoris = Kategori::all();
        return view('adminpage.components.dataKategori.index', [
            'kategoris' => $kategoris
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('adminpage.components.dataKategori.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;
        $validateData = $request->validate([
            'nama' => 'required|max:255',
        ]);

        Kategori::create($validateData);

        return redirect('/data-kategori')->with('berhasil', 'Kategori Baru Telah Dibuat!');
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
        $kategori = Kategori::findOrFail($id);
        return view('adminpage.components.dataKategori.edit', [
            'kategori' => $kategori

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

        $rules = [
            'nama' => 'required|max:255',
        ];

        $validateData = $request->validate($rules);

        Kategori::where('id', $id)->update($validateData);

        return redirect('/data-kategori')->with('berhasil', 'Data Kategori Telah Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $kategori = Kategori::where('id', $id)->first();
        $kategori->delete();

        Produk::where('kategori_id', $kategori->id)->delete();
        return redirect('/data-kategori')->with('berhasil', 'Data Kategori Telah Dihapus!');
    }

    public function list(Kategori $kategori)
    {
        $kategori = Kategori::findOrFail($kategori->id);
        $produks = Produk::where('kategori_id', $kategori->id)->get();
        return view('adminpage.components.dataKategori.list', [
            'produks' => $produks,
            'kategori' => $kategori
        ]);
    }
}
