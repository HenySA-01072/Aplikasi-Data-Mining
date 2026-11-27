<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ✅ VALIDASI (TIDAK PERLU ROLE)
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // ✅ CARI USER
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        // ✅ CEK PASSWORD
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // 🔐 LOGIN USER
        Auth::login($user);

        $request->session()->regenerate();

        // 🔥 CEK ROLE DARI DATABASE (AMAN)
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil sebagai Admin');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Login berhasil sebagai User');
    }

    // ✅ LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout');
    }
}