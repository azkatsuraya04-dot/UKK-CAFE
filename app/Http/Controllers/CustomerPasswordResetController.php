<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerPasswordResetController extends Controller
{
    /**
     * Menampilkan daftar Pelanggan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $customers = User::query()
            ->where('role', 'pelanggan')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.reset-password.index', compact(
            'customers',
            'search'
        ));
    }

    /**
     * Mereset password Pelanggan.
     */
    public function store(User $customer): RedirectResponse
    {
        abort_unless($customer->role === 'pelanggan', 404);

        $temporaryPassword = $this->generateTemporaryPassword();

        $customer->update([
            'password' => $temporaryPassword,
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('customers.password-reset.index')
            ->with('status', 'Password Pelanggan berhasil direset.')
            ->with('temporary_password', $temporaryPassword)
            ->with('temporary_customer_name', $customer->name)
            ->with('temporary_customer_phone', $customer->phone);
    }

    /**
     * Membuat password sementara yang memenuhi PasswordPolicy.
     */
    private function generateTemporaryPassword(): string
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';

        $allCharacters = $uppercase . $lowercase . $numbers;

        $characters = [
            $uppercase[random_int(0, strlen($uppercase) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
        ];

        // Menambahkan karakter acak hingga 12 karakter.
        for ($i = 0; $i < 10; $i++) {
            $characters[] = $allCharacters[
                random_int(0, strlen($allCharacters) - 1)
            ];
        }

        // Mengacak posisi karakter menggunakan random_int.
        for ($i = count($characters) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);

            [$characters[$i], $characters[$j]] =
                [$characters[$j], $characters[$i]];
        }

        return implode('', $characters);
    }
}
