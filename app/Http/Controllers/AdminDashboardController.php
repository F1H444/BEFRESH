<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\Produk;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // master data
        $kategoris = Kategori::all();
        $barangs = Produk::all();
        $barangSiap = Produk::where('stock', '!=', 0)->get();


        // penjualan
        $belumDibayar = Checkout::where('payment_status', '1')->get();
        $menungguKonfirmasi = Checkout::where('status', '1')->get();
        $diproses = Checkout::where('status', '2')->get();
        $dikirim = Checkout::where('status', '3')->get();
        $penjualanSelesai = Checkout::withTrashed()->where('status', '4')->get();
        $hasilPenjualan = 0;
        foreach ($penjualanSelesai as $selesai) {
            $hasilPenjualan += $selesai->total;
        }

        // data lainnya
        $users = User::where('level', 'user')->get();
        $komentars = Komentar::all();

        $pesanans = Checkout::where('status', 4)->select(DB::raw("COUNT(*) as count"), DB::raw("MONTHNAME(created_at) as month_name"))
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw("Month(created_at)"))
            ->pluck('count', 'month_name');

        $labelPesanan = $pesanans->keys();
        $dataPesanan = $pesanans->values();
        return view('adminpage.components.dashboard', [
            'kategoris' => $kategoris,
            'barangs' => $barangs,
            'barangSiap' => $barangSiap,
            'belumDibayar' => $belumDibayar,
            'menungguKonfirmasi' => $menungguKonfirmasi,
            'diproses' => $diproses,
            'dikirim' => $dikirim,
            'penjualanSelesai' => $penjualanSelesai,
            'hasilPenjualan' => $hasilPenjualan,
            'penjualanSelesai' => $penjualanSelesai,
            'users' => $users,
            'komentars' => $komentars,
            'labelPesanan' => $labelPesanan,
            'dataPesanan' => $dataPesanan,
        ]);
    }

    public function setting()
    {
        $setting = Setting::first();

        return view('adminpage.components.settingAdmin.setting', [
            'setting' => $setting
        ]);
    }

    public function komentarAdmin()
    {
        $komentars = Komentar::all();

        return view('adminpage.components.komentarAdmin.komentar', [
            'komentars' => $komentars
        ]);
    }

    public function seluruhUser()
    {
        $users = User::where('level', 'user')->get();

        return view('adminpage.components.seluruhUser.seluruhUser', [
            'users' => $users
        ]);
    }

    public function settingProses(Request $request)
    {
        $setting = Setting::where('id', 1)->first();

        $data = $request->validate([
            'gambar_1' => 'nullable|image|max:1028',
            'gambar_2' => 'nullable|image|max:1028',
            'gambar_3' => 'nullable|image|max:1028',
        ]);

        if (!isset($setting)) {
            if ($request->file('gambar_1')) {
                $data['gambar_1'] = $request->file('gambar_1')->store('settingImg', 'public');
            }
            if ($request->file('gambar_2')) {
                $data['gambar_2'] = $request->file('gambar_2')->store('settingImg', 'public');
            }
            if ($request->file('gambar_3')) {
                $data['gambar_3'] = $request->file('gambar_3')->store('settingImg', 'public');
            }

            Setting::create($data);

            return back()->with('success', 'Carousel Berhasil Diubah!');
        } else {
            if ($request->file('gambar_1')) {
                if (file_exists(storage_path('app/public/' . $setting->gambar_1) && isset($setting->gambar_1))) {
                    unlink(storage_path('app/public/' . $setting->gambar_1));
                }
                $data['gambar_1'] = $request->file('gambar_1')->store('settingImg', 'public');
            } else {
                $data['gambar_1'] = $setting->gambar_1;
            }

            if ($request->file('gambar_2')) {
                if (file_exists(storage_path('app/public/' . $setting->gambar_2) && isset($setting->gambar_2))) {
                    unlink(storage_path('app/public/' . $setting->gambar_2));
                }
                $data['gambar_2'] = $request->file('gambar_2')->store('settingImg', 'public');
            } else {
                $data['gambar_2'] = $setting->gambar_2;
            }

            if ($request->file('gambar_3')) {
                if (file_exists(storage_path('app/public/' . $setting->gambar_3) && isset($setting->gambar_3))) {
                    unlink(storage_path('app/public/' . $setting->gambar_3));
                }
                $data['gambar_3'] = $request->file('gambar_3')->store('settingImg', 'public');
            } else {
                $data['gambar_3'] = $setting->gambar_3;
            }

            Setting::where('id', 1)->update($data);

            return back()->with('success', 'Carousel Berhasil Diubah!');
        }
    }

    public function ubahProfile() {
        return view('adminpage.components.profile');
    }
}
