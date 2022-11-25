<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\View\View;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // public function __construct()
    // {
    //     if (auth()->user()) {
    //         $keranjangs = Keranjang::where('user_id', auth()->user()->id)->with(['produk'])->get();
    //         $total = 0;
    //         foreach ($keranjangs as $keranjang) {
    //             $total += $keranjang->subtotal;
    //         }
    //         view()->share([
    //             'keranjangs' => $keranjangs,
    //             'total' => $total
    //         ]);
    //     }
    // }
}
