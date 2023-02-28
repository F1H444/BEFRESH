<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view('landingpage.profile');
    }

    public function update(Request $request)
    {
        // return $request;
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'no_telp' => 'required|numeric',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore(auth()->user()->id, 'id')
            ],
            'foto' => 'nullable|image|max:2048'
        ]);

        if (!isset($validatedData['foto'])) {
            $validatedData['foto'] = auth()->user()->foto;
        } else {
            $validatedData['foto'] = $request->foto->store('fotoProfil', 'public');
        }
        // return 'tes';

        User::where('id', auth()->user()->id)->update($validatedData);

        return back()->with('berhasil', 'Profil Telah di Update');
    }

    public function changePassword(Request $request, User $user)
    {
        // return $request;
        $request->validate([
            'old_pass' => 'required',
            'new_pass' => 'required',
            'konf_pass' => 'required'
        ]);

        $pass = User::findorFail($user->id);

        if (Hash::check($request->old_pass, $pass->password)) {
            if ($request->new_pass == $request->konf_pass) {
                User::find($user->id)->update([
                    'password' => Hash::make($request->new_pass)
                ]);
                return back()->with('berhasil', 'Password Berhasil di ubah');
            } else {
                return back()->with('error', 'Konfirmasi Password tidak sama');
            }
        } else {
            return back()->with('error', 'Password Lama salah');
        }
    }
}
