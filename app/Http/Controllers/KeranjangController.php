<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{

    public function index()
    {
        $keranjangs = Keranjang::where('user_id', auth()->user()->id)->with(['produk'])->get();
        $total = 0;
        foreach ($keranjangs as $keranjang) {
            $total += $keranjang->subtotal;
        }
        return view('landingpage.cart', [
            'keranjangs' => $keranjangs,
            'total' => $total
        ]);
    }

    public function addToCart(Request $request, Produk $produk)
    {
        $request->validate([
            'type' => 'string|in:many,single',
        ]);

        $produk = Produk::findOrFail($produk->id);


        $keranjang = Keranjang::where('produk_id', $produk->id)->where('user_id', auth()->user()->id)->first();
        if ($request->type == "single") {
            if ($request->kuantitas == null || $request->kuantitas == 0) {
                return back()->with('error', 'Kuantitas tidak boleh 0');
            } else {
                if ($keranjang) {
                    $keranjang->update([
                        'kuantitas' => $keranjang->kuantitas + $request->kuantitas
                    ]);
                    return back()->with('success', 'Berhasil menambahkan ke keranjang');
                } else {
                    Keranjang::create([
                        'produk_id' => $produk->id,
                        'kuantitas' => $request->kuantitas,
                        'user_id' => auth()->user()->id
                    ]);
                    return back()->with('success', 'Berhasil menambahkan ke keranjang');
                }
            }
        } else if ($request->type == "many") {
            if ($keranjang) {
                $keranjang->update([
                    'kuantitas' => $keranjang->kuantitas + 1
                ]);
                return back()->with('success', 'Berhasil menambahkan ke keranjang');
            } else {
                Keranjang::create([
                    'produk_id' => $produk->id,
                    'kuantitas' => '1',
                    'user_id' => auth()->user()->id
                ]);
                return back()->with('success', 'Berhasil menambahkan ke keranjang');
            }
        }
    }

    public function hapus(Keranjang $keranjang)
    {
        $hapusBarang = Keranjang::findOrFail($keranjang->id);
        $hapusBarang->delete();
        return back()->with('success', 'Berhasil menghapus barang dari keranjang');
    }

    public function updateCart(Keranjang $keranjang, Request $request)
    {
        $keranjang = Keranjang::findOrFail($keranjang->id);
        $keranjang->update([
            'kuantitas' => $request->kuantitas
        ]);
        return back()->with('success', 'Berhasil mengubah kuantitas barang');
    }
}
