<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DashboardUserController extends Controller
{
    public function shop() {
        $produks = Produk::with(['kategori'])->latest()->get();
        $kategoris = Kategori::all();
        return view('landingpage.shop', [
            'produks'=>$produks,
            'kategoris'=>$kategoris,
            'title'=>'Semua Produk'
        ]);
    }

    public function kproduk(Kategori $kategori) {
        $produks = Produk::where('kategori_id', $kategori->id)->get();
        $kategoris = Kategori::all();
        return view('landingpage.shop', [
            'produks'=>$produks,
            'kategoris'=>$kategoris,
            'title'=>$kategori->nama
        ]);
    }
}
