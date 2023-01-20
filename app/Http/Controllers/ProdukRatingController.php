<?php

namespace App\Http\Controllers;

use App\Models\ProdukRating;
use Illuminate\Http\Request;

class ProdukRatingController extends Controller
{
    public function index(Request $request)
    {
        $rating = ProdukRating::where('user_id', auth()->user()->id)->where('produk_id', $request->produk_id)->first();

        if ($rating !== null) {
            $rating->update(['rating' => $request->rating]);
            return back()->with('success', 'Rating Berhasil Disimpan!');
        } else {
            $rating = ProdukRating::create([
                'user_id' => auth()->user()->id,
                'produk_id' => $request->produk_id,
                'rating' => $request->rating
            ]);
            return back()->with('success', 'Rating Berhasil Disimpan!');
        }
    }
}
