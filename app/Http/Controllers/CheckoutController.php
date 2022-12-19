<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\Checkout;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use App\Services\Midtrans\CreateSnapTokenService;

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
            'daftar_alamats' => $daftar_alamats,
        ]);
    }

    public function pembayaran(Request $request)
    {
        // return $request;
        $keranjangs = Keranjang::where('user_id', auth()->user()->id)->with(['produk', 'user'])->get();
        $total = 0;
        foreach ($keranjangs as $keranjang) {
            $total += $keranjang->subtotal;
        }
        $daftar_alamats = Alamat::with(['user'])->find($request->daftar_alamat_id);
        return view('landingpage.pembayaran', [
            'keranjangs' => $keranjangs,
            'daftar_alamats' => $daftar_alamats,
            'total' => $total
        ]);
    }

    public function charger(Request $request)
    {
        // return $request;
        // $barangs = Barang::all();

        $data = $request->validate([
            'daftar_alamat_id' => 'required',
            'courier' => 'required',
            'layanan' => 'required',
            'catatan' => 'string|nullable',
            'ongkir' => 'required',
            'estimasi' => 'required',
        ]);

        $keranjangs = Keranjang::where('user_id', auth()->user()->id)->with(['produk', 'user'])->get();

        $total = 0;
        foreach ($keranjangs as $keranjang) {
            $total += $keranjang->subtotal;
        }

        $total += $request->ongkir;

        $input = [
            'user_id' => auth()->user()->id,
            'alamat_id' => $request->daftar_alamat_id,
            'courier' => $request->courier,
            'layanan' => $request->layanan,
            'catatan' => $request->catatan,
            'ongkir' => $request->ongkir,
            'estimasi' => $request->estimasi,
            'total' => $total,
        ];
        $checkout = Checkout::create($input);

        foreach ($keranjangs as $keranjang) {
            Pesanan::create([
                'produk_id' => $keranjang->produk_id,
                'checkout_id' => $checkout->id,
                'kuantitas' => $keranjang->kuantitas,
                'sub_total' => $keranjang->subtotal
            ]);

            $produk = Produk::find($keranjang->produk_id);
            $produk->update([
                'stok' => $produk->stok - $keranjang->kuantitas
            ]);

            Keranjang::destroy($keranjang->id);
        }

        $checkout = Checkout::with(['pesanans'])->where('id', $checkout->id)->first();

        $midtrans = new CreateSnapTokenService($checkout);
        $snapToken = $midtrans->getSnapToken();

        $checkout->snap_token = $snapToken;
        $checkout->save();

        return response()->json([
            'snap_token' => $snapToken,
        ]);
    }

    public function show(Checkout $checkout)
    {
        $checkout = Checkout::with(['alamats', 'pesanan'])->find($checkout->id);
        $snapToken = $checkout->snap_token;

        return view('landingpage.detailPesanan', compact('snapToken', 'checkout'));
    }
}
