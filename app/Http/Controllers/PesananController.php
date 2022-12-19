<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $checkouts = Checkout::where('user_id', auth()->user()->id)->with(['alamat', 'user', 'pesanans'])->get();
        return view('landingpage.pesanans', [
            'checkouts' => $checkouts,
        ]);
    }

    public function detailPesanan(Checkout $checkout)
    {
        $checkout = Checkout::where('id', $checkout->id)->with(['alamat', 'user', 'pesanans'])->first();

        return view('landingpage.detailPesanan', [
            'checkout' => $checkout,
        ]);
    }
}
