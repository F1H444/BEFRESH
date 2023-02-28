<?php

namespace App\Http\Controllers;

use App\Models\ProdukRating;
use Illuminate\Http\Request;

class ProdukRatingController extends Controller
{
    public function index(Request $request)
    {
        if (!isset($request->rating)) {
            return back()->with('error', "Isi Rating Terlebih Dahulu");
        } else {
            ProdukRating::create([
                'pesanan_id' => $request->pesanan_id,
                'produk_id' => $request->produk_id,
                'user_id' => auth()->user()->id,
                'rating' => $request->rating
            ]);

            return back()->with('success', 'Rating Berhasil Disimpan!');
        }
    }
}
