@extends('layouts.app')

    {{-- HALAMAN FORM EDIT MENU --}}
@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('menus.index') }}"
           class="text-sm font-medium text-amber-800 hover:text-amber-950">
            ← Kembali ke Daftar Menu
        </a>

        <h1 class="mt-3 text-2xl font-bold text-stone-800">
            Ubah Menu
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Perbarui informasi {{ $menu->name }}.
        </p>
    </div>

    <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
        {{-- FORM MENU DIPAKAI BERSAMA OLEH HALAMAN TAMBAH DAN EDIT --}}
        @include('menus._form')
    </div>

</div>
@endsection