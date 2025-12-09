<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLogin() {
        return view('login_manual');
    }

    // 2. Proses Login (Hardcoded sesuai Soal)
    public function processLogin(Request $request) {
        $user = $request->username;
        $pass = $request->password;

        // Cek Admin
        if ($user == 'admin' && $pass == 'admin123') {
            session([
                'username' => 'admin',
                'role' => 'admin',
                'is_login' => true
            ]);
            return redirect()->route('products.index');
        }
        
        // Cek User Biasa (Opsional sesuai soal)
        elseif ($user == 'user' && $pass == 'user123') {
            session([
                'username' => 'user',
                'role' => 'user',
                'is_login' => true
            ]);
            return redirect()->route('products.index'); // Atau halaman lain
        }

        // Jika Salah
        return back()->with('error', 'Username atau Password salah');
    }

    // 3. Proses Logout
    public function logout() {
        session()->flush(); // Hapus semua session
        return redirect()->route('login');
    }
}