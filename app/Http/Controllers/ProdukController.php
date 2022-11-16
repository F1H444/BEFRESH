<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Produk $produk)
    {
        $produk = Produk::where('id', $produk->id)->with(['kategori'])->first();
        return view('landingpage.detail', [
            'produk' => $produk
        ]);
    }
}
