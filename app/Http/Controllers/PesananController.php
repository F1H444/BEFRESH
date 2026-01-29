<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $userId = auth()->user()->id;
        $unpaidCheckouts = Checkout::where('user_id', $userId)->where('payment_status', '1')->where('status', '!=', '5')->get();

        // Auto-sync status with Midtrans for unpaid orders
        foreach ($unpaidCheckouts as $checkout) {
            $this->syncMidtransStatus($checkout);
        }

        $checkouts = Checkout::where('user_id', $userId)->with(['alamat', 'user', 'pesanans'])->orderBy('created_at', 'DESC')->get();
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

    public function belumDibayar()
    {
        $checkouts = Checkout::where('payment_status', '1')->latest()->get();
        return view('adminpage.components.pesananStatus.belumDibayar', [
            'checkouts' => $checkouts
        ]);
    }
    public function menungguKonfirmasi()
    {
        $checkouts = Checkout::where('status', '1')->latest()->get();
        return view('adminpage.components.pesananStatus.menunggu', [
            'checkouts' => $checkouts
        ]);
    }
    public function diproses()
    {
        $checkouts = Checkout::where('status', '2')->latest()->get();
        return view('adminpage.components.pesananStatus.diproses', [
            'checkouts' => $checkouts
        ]);
    }
    public function dikirim()
    {
        $checkouts = Checkout::where('status', '3')->latest()->get();
        return view('adminpage.components.pesananStatus.dikirim', [
            'checkouts' => $checkouts
        ]);
    }
    public function selesai()
    {
        $checkouts = Checkout::withTrashed()->where('status', '4')->latest()->get();
        return view('adminpage.components.pesananStatus.selesai', [
            'checkouts' => $checkouts,
        ]);
    }
    public function dibatalkan()
    {
        $checkouts = Checkout::withTrashed()->where('status', '5')->latest()->get();
        return view('adminpage.components.pesananStatus.batal', [
            'checkouts' => $checkouts,
        ]);
    }

    public function detailPesananAdmin(Checkout $checkout)
    {
        $checkout = Checkout::where('id', $checkout->id)->with(['alamat', 'user', 'pesanans'])->first();

        return view('adminPage.components.pesananAdmin.detailPesanan', [
            'checkout' => $checkout,
        ]);
    }


    public function changeStatus(Request $request, Checkout $checkout)
    {
        if ($request->action == 'batal') {
            $checkout->update([
                'status' => '5',
            ]);
            return back()->with('success', 'Pesanan berhasil dibatalkan');
        } else if ($request->action == 'terima') {
            $checkout->update([
                'status' => '4',
            ]);
            return back()->with('success', 'Pesanan Telah diterima');
        } else if ($request->action == 'hapus') {
            $checkout->delete();
            return back()->with('success', 'Pesanan berhasil dihapus');
        } else if ($request->action == 'konfirmasi') {
            $checkout->update([
                'status' => '2',
            ]);
            return back()->with('success', 'Pesanan berhasil dikonfirmasi');
        } else if ($request->action == 'kirim') {
            $checkout->update([
                'status' => '3',
            ]);
            return back()->with('success', 'Pesanan berhasil dikirim');
        }

        return back();
    }

    public function cekStatus(Checkout $checkout)
    {
        $result = $this->syncMidtransStatus($checkout);

        if ($result['status'] == 'success') {
            return back()->with('success', $result['message']);
        } elseif ($result['status'] == 'info') {
            return back()->with('info', $result['message']);
        } else {
            return back()->with('error', $result['message']);
        }
    }

    private function syncMidtransStatus(Checkout $checkout)
    {
        $serverKey = config('midtrans.server_key');
        $orderId = $checkout->id;
        $url = "https://api.sandbox.midtrans.com/v2/$orderId/status";

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
            ])->get($url);

            $data = $response->json();

            if ($response->successful() && isset($data['transaction_status'])) {
                $transactionStatus = $data['transaction_status'];

                if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                    $checkout->update([
                        'payment_status' => 2,
                        'status' => 1
                    ]);
                    return ['status' => 'success', 'message' => 'Pembayaran berhasil dikonfirmasi!'];
                } elseif ($transactionStatus == 'pending') {
                    return ['status' => 'info', 'message' => 'Pesanan masih menunggu pembayaran.'];
                } elseif ($transactionStatus == 'expire') {
                    $checkout->update(['payment_status' => 3]);
                    return ['status' => 'error', 'message' => 'Pesanan sudah kadaluarsa.'];
                } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny') {
                    $checkout->update(['payment_status' => 4]);
                    return ['status' => 'error', 'message' => 'Pesanan dibatalkan atau ditolak.'];
                }
            } else {
                return ['status' => 'info', 'message' => 'Pesanan belum diproses di Midtrans.'];
            }
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Gagal sinkronisasi: ' . $e->getMessage()];
        }

        return ['status' => 'info', 'message' => 'Status: ' . ($data['transaction_status'] ?? 'None')];
    }
}
