<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginCek(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            if (Auth::user()->role === 'admin' || Auth::user()->role === 'staff') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('dashboard');
        } else {
            return redirect()->back()->withErrors([
                'email' => 'Email anda tidak ditemukan',
                'password' => 'Silahkan periksa kembali password Anda',
            ]);
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
