<?php

namespace App\Http\Controllers;

use App\Rules\PasswordPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasswordController extends Controller
{
    /**
     * Menampilkan halaman ganti password.
     */
    public function edit(): View
    {
        return view('auth.password');
    }

    /**
     * Memproses perubahan password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                new PasswordPolicy(),
                'confirmed',
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',

            'current_password.current_password' =>
                'Password lama tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak sesuai.',
        ]);

        // Memperbarui password pengguna yang sedang login.
        // Model User otomatis melakukan hash melalui cast hashed.
        $request->user()->update([
            'password' => $validated['password'],
        ]);

        // Memperbarui session.
        $request->session()->regenerate();

        return redirect()
            ->route('password.edit')
            ->with('status', 'Password berhasil diperbarui.');
    }
}
