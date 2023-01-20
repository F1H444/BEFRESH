<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProdukRating;
use Illuminate\Http\Request;

class RatingAdminController extends Controller
{
    public function index()
    {
        $produks = Produk::latest()->get();
        $produks = $produks->map(function ($produk) {
            $produkRatings = ProdukRating::where('produk_id', '=', $produk->id)->get();
            $hitungProduk = $produkRatings->count();
            if ($hitungProduk == 0) {
                $produk->rating = 0;
                $produk->user = 0;
            } else {
                $rating = $produkRatings->sum('rating') / $produkRatings->count();
                $produk->rating = $rating;
                $produk->user = $hitungProduk;
            }
            return $produk;
        });

        return view('adminpage.components.ratingUser.ratingUser', [
            "produks" => $produks,
        ]);
    }
}
