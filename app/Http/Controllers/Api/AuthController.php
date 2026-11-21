<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Menangani autentikasi Pelanggan melalui REST API.
 */
class AuthController extends Controller
{
    /**
     * Aturan password untuk registrasi dan penggantian password.
     *
     * Ketentuan:
     * - Minimal 8 karakter.
     * - Minimal 1 huruf besar.
     * - Minimal 1 angka.
     * - Simbol tidak wajib.
     */
    private function passwordRules(): array
    {
        return [
            'required',
            'string',
            'min:8',
            'regex:/^(?=.*[A-Z])(?=.*[0-9]).+$/',
            'confirmed',
        ];
    }

    /**
     * Pesan validasi password dalam Bahasa Indonesia.
     */
    private function passwordMessages(): array
    {
        return [
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.regex' => 'Password harus memiliki minimal 1 huruf besar dan 1 angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }

    /**
     * Registrasi akun Pelanggan menggunakan nomor HP.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9]{10,20}$/',
                'unique:users,phone',
            ],
            'password' => $this->passwordRules(),
        ], array_merge(
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'name.max' => 'Nama maksimal 255 karakter.',
                'phone.required' => 'Nomor HP wajib diisi.',
                'phone.regex' => 'Nomor HP harus terdiri dari 10 sampai 20 digit angka.',
                'phone.unique' => 'Nomor HP sudah terdaftar. Gunakan nomor lain.',
            ],
            $this->passwordMessages()
        ));

        $user = User::create([
            'name' => trim($validated['name']),
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => 'pelanggan',
            'must_change_password' => false,
        ]);

        $token = $user->createToken('android')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $user->role,
                'must_change_password' => $user->must_change_password,
            ],
        ], 201);
    }

    /**
     * Memeriksa kredensial dan membuat token akses Pelanggan.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'phone' => [
                'required',
                'string',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'pelanggan')
            ->first();

        if (
            !$user ||
            !Hash::check($validated['password'], $user->password)
        ) {
            return response()->json([
                'message' => 'Nomor HP atau password salah.',
            ], 401);
        }

        $token = $user->createToken('android')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $user->role,
                'must_change_password' => $user->must_change_password,
            ],
        ]);
    }

    /**
     * Mencabut token akses yang sedang digunakan.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * Mengubah password dan mencabut token dari perangkat lain.
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],
            'password' => $this->passwordRules(),
        ], array_merge(
            [
                'current_password.required' => 'Password saat ini wajib diisi.',
            ],
            $this->passwordMessages()
        ));

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        $user->password = $validated['password'];
        $user->must_change_password = false;
        $user->save();

        // Cabut token dari perangkat lain, pertahankan token saat ini.
        $currentToken = $user->currentAccessToken();

        if ($currentToken instanceof \Laravel\Sanctum\PersonalAccessToken) {
            $user->tokens()
                ->where('id', '!=', $currentToken->getKey())
                ->delete();
        }

        return response()->json([
            'message' => 'Password berhasil diubah.',
            'must_change_password' => false,
        ]);
    }
}
