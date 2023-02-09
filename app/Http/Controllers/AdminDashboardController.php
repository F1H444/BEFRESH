<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('adminpage.components.dashboard');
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
}
