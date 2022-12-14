<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\Keranjang;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjangs = Keranjang::where('user_id', auth()->user()->id)->with(['produk', 'user'])->get();
        $total = 0;
        foreach ($keranjangs as $keranjang) {
            $total += $keranjang->subtotal;
        }
        $daftar_alamats = Alamat::where('user_id', auth()->user()->id)->get();
        return view('landingpage.checkout', [
            'keranjangs' => $keranjangs,
            'total' => $total,
            // 'daftar_alamats' => $daftar_alamats,
        ]);
    }
}
