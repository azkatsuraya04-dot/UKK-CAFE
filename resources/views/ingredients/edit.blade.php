
@extends('layouts.app')

@section('title', 'Edit Bahan - Kedai Kopi Senja')

@section('content')

<div class="mb-7">

    <a href="{{ route('ingredients.index') }}"
       class="text-sm font-semibold text-[#a55e1d] hover:underline">
        ← Kembali ke Data Bahan
    </a>

    <p class="mb-2 mt-5 text-xs font-bold uppercase tracking-[0.2em] text-[#b27643]">
        Inventaris
    </p>

    <h2 class="font-serif text-3xl font-bold text-[#432719]">
        Edit Bahan
    </h2>

    <p class="mt-2 text-sm text-[#987d68]">
        Perbarui informasi bahan: {{ $ingredient->name }}
    </p>

</div>

<div class="max-w-4xl rounded-2xl border border-[#eadcc9] bg-[#fffdf9] p-6 shadow-sm sm:p-8">

    <form action="{{ route('ingredients.update', $ingredient) }}" method="POST">
        @csrf
        @method('PUT')

        @include('ingredients._form', [
            'ingredient' => $ingredient,
            'submitLabel' => 'Simpan Perubahan'
        ])
    </form>

</div>

@endsection
