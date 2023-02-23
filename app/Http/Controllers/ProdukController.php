<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ProdukRating;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Produk $produk)
    {
        $produk = Produk::where('id', $produk->id)->with(['kategori'])->first();
        if (isset(auth()->user()->id)) {
            $ratingUser = ProdukRating::where('user_id', auth()->user()->id)->where('produk_id', $produk->id)->first();
        } else {
            $ratingUser = null;
        }
        $produkRatings = ProdukRating::where('produk_id', '=', $produk->id)->get();
        if ($produkRatings->count() == 0) {
            $produk->rating = 0;
        } else {
            $rating = $produkRatings->sum('rating') / $produkRatings->count();
            $produk->rating = $rating;
        }
        if (isset(auth()->user()->id)) {
            $check = Pesanan::where('produk_id', $produk->id)->whereHas('checkout', function ($q) {
                $q->where('user_id', auth()->user()->id)->where('status', 4);
            })->first();
        } else {
            $check = null;
        }
        return view('landingpage.detail', [
            'produk' => $produk,
            'ratingUser' => $ratingUser,
            'check' => $check
        ]);
    }

    public function cariProduk(Request $request)
    {
        if ($request->keyword == null || $request->keyword == '') {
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
        } else {
            $produks = Produk::with(['kategori'])->where('nama', 'LIKE', '%' . $request->keyword . '%')->latest()->get();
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
        }

        return response()->json($produks);
    }
}
