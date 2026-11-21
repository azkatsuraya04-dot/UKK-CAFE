
@extends('layouts.app')

@section('title', 'Tambah Bahan - Kedai Kopi Senja')

    {{-- HALAMAN FORM TAMBAH BAHAN --}}
@section('content')

<div class="mb-7">

    <a href="{{ route('ingredients.index') }}"
       class="text-sm font-semibold text-[#9d5d62] hover:underline">
        ← Kembali ke Data Bahan
    </a>

    <p class="mb-2 mt-5 text-xs font-bold uppercase tracking-[0.2em] text-[#b06c70]">
        Inventaris
    </p>

    <h2 class="font-serif text-3xl font-bold text-[#4a3035]">
        Tambah Bahan
    </h2>

    <p class="mt-2 text-sm text-[#98797b]">
        Masukkan informasi bahan baku baru.
    </p>

</div>

<div class="max-w-4xl rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-6 shadow-sm sm:p-8">

    {{-- FORM MENGGUNAKAN PARTIAL YANG SAMA DENGAN HALAMAN EDIT --}}
    <form action="{{ route('ingredients.store') }}" method="POST">
        @csrf

        @include('ingredients._form', [
            'ingredient' => null,
            'submitLabel' => 'Simpan Bahan'
        ])
    </form>

</div>

@endsection
