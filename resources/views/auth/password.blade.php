
@extends('layouts.app')

@section('title', 'Ganti Password - Kedai Kopi Senja')

@section('content')

<div class="mx-auto max-w-2xl space-y-6">

    {{-- JUDUL --}}
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#b06c70]">
            Pengaturan Akun
        </p>

        <h1 class="font-serif text-3xl font-bold text-[#4a3035]">
            Ganti Password
        </h1>

        <p class="mt-2 text-sm text-[#98797b]">
            Perbarui password akun Anda untuk menjaga keamanan akun.
        </p>
    </div>

    {{-- FORM GANTI PASSWORD --}}
    <div class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-6 shadow-sm">

        <form
            action="{{ route('password.update') }}"
            method="POST"
            class="space-y-5"
        >
            @csrf
            @method('PUT')

            {{-- PASSWORD LAMA --}}
            <div>
                <label
                    for="current_password"
                    class="mb-2 block text-sm font-semibold text-[#69474b]"
                >
                    Password Lama
                </label>

                <div class="password-field">
                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-[#ead6d8] bg-white px-4 py-3 text-sm outline-none focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
                        placeholder="Masukkan password lama"
                    >
                    <button type="button" class="password-toggle" data-password-toggle="current_password" aria-label="Tampilkan password" aria-pressed="false">
                        <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                        <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.2 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.7C3.8 8.2 2.5 12 2.5 12s3.3 6 9.5 6c1.1 0 2.1-.2 3-.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                @error('current_password')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- PASSWORD BARU --}}
            <div>
                <label
                    for="password"
                    class="mb-2 block text-sm font-semibold text-[#69474b]"
                >
                    Password Baru
                </label>

                <div class="password-field">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-xl border border-[#ead6d8] bg-white px-4 py-3 text-sm outline-none focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
                        placeholder="Masukkan password baru"
                    >
                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Tampilkan password" aria-pressed="false">
                        <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                        <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.2 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.7C3.8 8.2 2.5 12 2.5 12s3.3 6 9.5 6c1.1 0 2.1-.2 3-.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                @error('password')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div>
                <label
                    for="password_confirmation"
                    class="mb-2 block text-sm font-semibold text-[#69474b]"
                >
                    Konfirmasi Password Baru
                </label>

                <div class="password-field">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-xl border border-[#ead6d8] bg-white px-4 py-3 text-sm outline-none focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
                        placeholder="Ulangi password baru"
                    >
                    <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Tampilkan password" aria-pressed="false">
                        <svg data-eye-open class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                        <svg data-eye-closed class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m3 3 18 18M10.6 6.2A10.8 10.8 0 0 1 12 6c6.2 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.7C3.8 8.2 2.5 12 2.5 12s3.3 6 9.5 6c1.1 0 2.1-.2 3-.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- KETENTUAN PASSWORD --}}
            <div class="rounded-xl border border-[#ead7d8] bg-[#f8ecea] p-4">
                <p class="text-sm font-semibold text-[#69474b]">
                    Ketentuan Password Baru
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-[#94797b]">
                    <li>Minimal 8 karakter.</li>
                    <li>Memiliki minimal 1 huruf kapital.</li>
                    <li>Memiliki minimal 1 angka.</li>
                </ul>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap gap-3 pt-2">

                <button
                    type="submit"
                    class="rounded-xl bg-[#ad626c] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#a65f65]"
                >
                    Simpan Password
                </button>

                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-xl border border-[#ead6d8] px-6 py-3 text-sm font-semibold text-[#79565b] transition hover:bg-[#f8ecea]"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
