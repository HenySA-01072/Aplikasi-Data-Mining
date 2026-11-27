<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Update profil user (nama & password).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = [
                'required',
                'string',
                Password::min(6),
                'confirmed',
            ];
        }

        $validated = $request->validate($rules);

        $data = ['name' => $validated['name']];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Pakai DB update langsung, lebih aman jika model tidak punya method save()
        DB::table('users')
            ->where('id', $user->id)
            ->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}