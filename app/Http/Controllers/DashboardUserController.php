<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\ProdukRating;
use Illuminate\Http\Request;

class DashboardUserController extends Controller
{
    public function shop()
    {
        $produks = Produk::with(['kategori'])->latest()->get();
        $produks = $produks->map(function ($produk) {
            $produkRatings = ProdukRating::where('produk_id', '=', $produk->id)->get();
            if ($produkRatings->count() == 0) {
                $produk->rating = 0;
            } else {
                $rating = $produkRatings->sum('rating') / $produkRatings->count();
                $produk->rating = $rating;
            }
            return $produk;
        });
        $kategoris = Kategori::all();
        return view('landingpage.shop', [
            'produks' => $produks,
            'kategoris' => $kategoris,
            'title' => 'Semua Produk'
        ]);
    }

    public function kproduk(Kategori $kategori)
    {
        $produks = Produk::where('kategori_id', $kategori->id)->with(['kategori'])->get();
        $produks = $produks->map(function ($produk) {
            $produkRatings = ProdukRating::where('produk_id', '=', $produk->id)->get();
            if ($produkRatings->count() == 0) {
                $produk->rating = 0;
            } else {
                $rating = $produkRatings->sum('rating') / $produkRatings->count();
                $produk->rating = $rating;
            }
            return $produk;
        });
        $kategoris = Kategori::all();
        return view('landingpage.shop', [
            'produks' => $produks,
            'kategoris' => $kategoris,
            'kategori' => $kategori,
            'title' => $kategori->nama
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        $data = $request->validate([
            'komentar' => 'max:255'
        ]);

        $data['user_id'] = auth()->user()->id;

        Komentar::create($data);
        return back()->with('success', 'Komentar Berhasil Ditambahkan!');
    }
}
