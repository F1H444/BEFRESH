<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register.index', [
            'title' => 'Register Page',
        ]);
    }

    public function register(Request $request)
    {
        // return $request;
        $validasi = $request->validate([
            'name' => 'required|max:255',
            'no_telp' => 'required|min:11|numeric',
            'email' => 'required|unique:users',
            'password' => 'required|min:5'
        ]);

        $validasi['password'] = Hash::make($validasi['password']);

        User::create($validasi);

        return redirect('/login')->with('berhasil', 'Registrasi berhasil, Silahkan login!');
    }
}
