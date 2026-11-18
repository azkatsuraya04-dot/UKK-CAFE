
@extends('layouts.app')

@section('title', 'Ganti Password - Kedai Kopi Senja')

@section('content')

<div class="mx-auto max-w-2xl space-y-6">

    {{-- JUDUL --}}
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#b27643]">
            Pengaturan Akun
        </p>

        <h1 class="font-serif text-3xl font-bold text-[#432719]">
            Ganti Password
        </h1>

        <p class="mt-2 text-sm text-[#987d68]">
            Perbarui password akun Anda untuk menjaga keamanan akun.
        </p>
    </div>

    {{-- FORM GANTI PASSWORD --}}
    <div class="rounded-2xl border border-[#eadcc9] bg-[#fffdf9] p-6 shadow-sm">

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
                    class="mb-2 block text-sm font-semibold text-[#60432f]"
                >
                    Password Lama
                </label>

                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border border-[#e8dac8] bg-white px-4 py-3 text-sm outline-none focus:border-[#c47a31] focus:ring-4 focus:ring-[#c47a31]/10"
                    placeholder="Masukkan password lama"
                >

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
                    class="mb-2 block text-sm font-semibold text-[#60432f]"
                >
                    Password Baru
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-xl border border-[#e8dac8] bg-white px-4 py-3 text-sm outline-none focus:border-[#c47a31] focus:ring-4 focus:ring-[#c47a31]/10"
                    placeholder="Masukkan password baru"
                >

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
                    class="mb-2 block text-sm font-semibold text-[#60432f]"
                >
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-xl border border-[#e8dac8] bg-white px-4 py-3 text-sm outline-none focus:border-[#c47a31] focus:ring-4 focus:ring-[#c47a31]/10"
                    placeholder="Ulangi password baru"
                >
            </div>

            {{-- KETENTUAN PASSWORD --}}
            <div class="rounded-xl border border-[#eadcc9] bg-[#f8f0e7] p-4">
                <p class="text-sm font-semibold text-[#60432f]">
                    Ketentuan Password Baru
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-[#806b59]">
                    <li>Minimal 8 karakter.</li>
                    <li>Memiliki minimal 1 huruf kapital.</li>
                    <li>Memiliki minimal 1 angka.</li>
                </ul>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap gap-3 pt-2">

                <button
                    type="submit"
                    class="rounded-xl bg-[#d6811c] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#b96a13]"
                >
                    Simpan Password
                </button>

                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-xl border border-[#e8dac8] px-6 py-3 text-sm font-semibold text-[#77563e] transition hover:bg-[#f8f0e7]"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
