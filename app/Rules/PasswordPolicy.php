<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordPolicy implements ValidationRule
{
    /**
     * Memeriksa apakah password memenuhi kebijakan.
     */
    public static function isValid(string $password): bool
    {
        $length = function_exists('mb_strlen')
            ? mb_strlen($password, 'UTF-8')
            : strlen($password);

        return $length >= 8
            && preg_match('/[A-Z]/', $password) === 1
            && preg_match('/[0-9]/', $password) === 1;
    }

    /**
     * Validasi password.
     */
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (!is_string($value)) {
            $fail('Password harus berupa teks.');
            return;
        }

        $length = function_exists('mb_strlen')
            ? mb_strlen($value, 'UTF-8')
            : strlen($value);

        if ($length < 8) {
            $fail('Password minimal harus 8 karakter.');
        }

        if (preg_match('/[A-Z]/', $value) !== 1) {
            $fail('Password harus memiliki minimal 1 huruf kapital.');
        }

        if (preg_match('/[0-9]/', $value) !== 1) {
            $fail('Password harus memiliki minimal 1 angka.');
        }
    }
}
