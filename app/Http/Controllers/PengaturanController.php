<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    // Tampilkan halaman pengaturan
    public function index()
    {
        $bkUsers = User::where('role', 'bk')->get();
        return view('admin.pengaturan', compact('bkUsers'));
    }

    // Ganti password admin sendiri
    public function updatePasswordAdmin(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi password tidak cocok.',
        ]);

        /** @var \App\Models\User $admin */
        $admin = Auth::user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.'])->withInput();
        }

        // Gunakan save() agar tidak double-hash karena $casts hashed
        $admin->password = $request->password;
        $admin->save();

        return back()->with('success', 'Password admin berhasil diubah.');
    }

    // Tambah akun BK baru
    public function tambahBk(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        // $casts hashed otomatis hash saat create()
        User::create([
            'username' => $request->username,
            'password' => $request->password,
            'role'     => 'bk',
        ]);

        return back()->with('success', 'Akun BK "' . $request->username . '" berhasil dibuat.');
    }

    // Reset password akun BK
    public function resetPasswordBk(Request $request)
    {
        $request->validate([
            'bk_id'    => 'required|exists:users,id',
            'password' => 'required|min:6|confirmed',
        ], [
            'bk_id.required'    => 'Pilih akun BK terlebih dahulu.',
            'bk_id.exists'      => 'Akun BK tidak ditemukan.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        /** @var \App\Models\User $bk */
        $bk = User::where('id', $request->bk_id)->where('role', 'bk')->firstOrFail();

        // $casts hashed otomatis hash saat save()
        $bk->password = $request->password;
        $bk->save();

        return back()->with('success', 'Password akun BK "' . $bk->username . '" berhasil direset.');
    }

    // Hapus akun BK
    public function hapusBk(int $id)
    {
        $bk = User::where('id', $id)->where('role', 'bk')->firstOrFail();
        $username = $bk->username;
        $bk->delete();

        return back()->with('success', 'Akun BK "' . $username . '" berhasil dihapus.');
    }
}