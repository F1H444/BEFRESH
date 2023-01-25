<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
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

        if ($validatedData['foto'] == null) {
            $validatedData['foto'] = auth()->user()->foto;
        } else {
            $validatedData['foto'] = $request->foto->store('fotoProfil', 'public');
        }
        // return 'tes';

        User::where('id', auth()->user()->id)->update($validatedData);

        return back()->with('berhasil', 'Profil Telah di Update');
    }
}
