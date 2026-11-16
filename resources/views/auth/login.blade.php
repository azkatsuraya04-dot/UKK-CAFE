
@extends('layouts.app')

@section('title', 'Login - Kedai Kopi Senja')

@section('content')

<div class="grid min-h-screen lg:grid-cols-2">

    {{-- PANEL KIRI --}}
    <section class="relative flex min-h-[300px] items-center justify-center overflow-hidden bg-gradient-to-br from-[#805334] via-[#4d2d1c] to-[#2c180f] px-8 py-14 text-center text-[#fff8ef]">

        <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full border border-white/10"></div>

        <div class="relative z-10 max-w-md">

            <div class="mx-auto mb-7 flex h-28 w-28 items-center justify-center rounded-full border border-white/20 bg-white/10 text-6xl shadow-2xl">
                ☕
            </div>

            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.35em] text-[#e7bf8f]">
                Welcome to
            </p>

            <h1 class="font-serif text-4xl font-bold sm:text-5xl">
                Kedai Kopi
                <br>
                Senja
            </h1>

            <div class="mx-auto my-6 h-1 w-16 rounded-full bg-[#d6811c]"></div>

            <p class="text-sm leading-7 text-[#ead8c6]">
                Secangkir cerita, sejuta inspirasi.
                <br>
                Kelola kedai dengan lebih mudah.
            </p>

            <div class="mt-12 text-3xl tracking-[0.5em] text-[#d9b58e]/60">
                ✦ ❧ ✦
            </div>

        </div>
    </section>

    {{-- PANEL LOGIN --}}
    <section class="flex items-center justify-center px-6 py-12 sm:px-12">

        <div class="w-full max-w-md">

            <div class="mb-9">
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.25em] text-[#b27643]">
                    Kedai Kopi Senja
                </p>

                <h2 class="font-serif text-3xl font-bold text-[#432719]">
                    Masuk ke Akun
                </h2>

                <p class="mt-2 text-sm text-[#987d68]">
                    Silakan login untuk melanjutkan.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-5 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-[#563a29]">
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
                        class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#493125] outline-none transition placeholder:text-[#b8a999] focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
                    >

                    @error('username')
                        <p class="mt-1.5 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#563a29]">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#493125] outline-none transition placeholder:text-[#b8a999] focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm text-[#806b59]">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-[#cbb69f] text-[#80502d] focus:ring-[#bd762f]"
                    >
                    Ingat saya
                </label>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#60391f] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#60391f]/15 transition hover:bg-[#7b4a28] focus:outline-none focus:ring-4 focus:ring-[#bd762f]/20"
                >
                    Masuk
                </button>

            </form>

            <p class="mt-8 text-center text-xs text-[#a58e7a]">
                © {{ date('Y') }} Kedai Kopi Senja
            </p>

        </div>
    </section>

</div>

@endsection
