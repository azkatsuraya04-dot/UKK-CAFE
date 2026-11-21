
@extends('layouts.app')

@section('title', 'Login - Kedai Kopi Senja')

@section('content')

<div class="grid min-h-screen lg:grid-cols-2">

    {{-- PANEL KIRI --}}
    <section class="relative flex min-h-[300px] items-center justify-center overflow-hidden login-brand-panel px-8 py-14 text-center text-[#fff9f7]">

        <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full border border-white/10"></div>

        <div class="relative z-10 max-w-md">

            <div class="login-brand-mark mx-auto mb-7 flex h-28 w-28 items-center justify-center rounded-full border text-6xl">
                <svg class="h-14 w-14" viewBox="0 0 48 48" aria-hidden="true" fill="none">
                    <path d="M9 19h25v11a9 9 0 0 1-9 9h-7a9 9 0 0 1-9-9V19Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M34 22h3a5 5 0 0 1 0 10h-4M15 14c0-2.5 2.5-3 2.5-5.5M23 14c0-2.5 2.5-3 2.5-5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M12 43h26" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" opacity=".6"/>
                </svg>
            </div>

            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.35em] login-kicker">
                Welcome to
            </p>

            <h1 class="font-serif text-4xl font-bold sm:text-5xl">
                Kedai Kopi
                <br>
                Senja
            </h1>

            <div class="mx-auto my-6 h-1 w-16 rounded-full bg-[#ad626c]"></div>

            <p class="text-sm leading-7 login-brand-copy">
                Secangkir cerita, sejuta inspirasi.
                <br>
                Kelola kedai dengan lebih mudah.
            </p>

            <div class="mt-12 text-3xl tracking-[0.5em] login-ornament">
                ✦ ❧ ✦
            </div>

        </div>
    </section>

    {{-- PANEL LOGIN --}}
    <section class="flex items-center justify-center px-6 py-12 sm:px-12">

        <div class="w-full max-w-md">

            <div class="mb-9">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.25em] text-[#b06c70]">
                    Kedai Kopi Senja
                </p>

                <h2 class="font-serif text-3xl font-bold text-[#4a3035]">
                    Masuk ke Akun
                </h2>

                <p class="mt-2 text-sm text-[#98797b]">
                    Silakan login untuk melanjutkan.
                </p>
            </div>

            @if (session('status'))
                <div data-dismissible-alert role="status" class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <span>{{ session('status') }}</span>
                    <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup pesan">×</button>
                </div>
            @endif

            @if ($errors->any())
                <div data-dismissible-alert role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <span>{{ $errors->first() }}</span>
                    <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup pesan">×</button>
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-[#69464a]">
                        Username
                    </label>

                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan username"
                        class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3.5 text-sm text-[#4a3033] outline-none transition placeholder:text-[#b59b9b] focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
                    >

                    @error('username')
                        <p class="mt-1.5 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#69464a]">
                        Password
                    </label>

                    <div class="password-field">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3.5 text-sm text-[#4a3033] outline-none transition placeholder:text-[#b59b9b] focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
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
                </div>

                <label class="flex items-center gap-2 text-sm text-[#94797b]">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-[#c7a7a5] text-[#865158] focus:ring-[#ad626c]"
                    >
                    Ingat saya
                </label>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#754248] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#754248]/15 transition hover:bg-[#8b5058] focus:outline-none focus:ring-4 focus:ring-[#ad626c]/20"
                >
                    Masuk
                </button>

            </form>

            <p class="mt-8 text-center text-xs text-[#a48787]">
                © {{ date('Y') }} Kedai Kopi Senja
            </p>

        </div>
    </section>

</div>

@endsection
