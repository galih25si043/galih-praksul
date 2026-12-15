<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/')->with('success', 'Anda sudah login sebagai ' . Auth::user()->name . ' (' . strtoupper(Auth::user()->role) . ').');
        }
        return view('pertemuan11');
    }

    public function login(Request $request)
    {
        $credentials =$request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {$request->session()->regenerate();
            return redirect('/')->with('success', 'Login berhasil! Selamat datang, ' . Auth::user()->name . ' (Role: ' . strtoupper(Auth::user()->role) . ').');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function dataUser()
    {
        $users = User::all();
        return view('data_user', compact('users'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect('/pertemuan-11')->with('success', 'Anda telah logout dan session dihapus.');
    }
}