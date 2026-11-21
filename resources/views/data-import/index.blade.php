
@extends('layouts.app')

@section('title', 'Impor Data CSV')

    {{-- HALAMAN IMPOR DATA BAHAN, MENU, DAN RESEP --}}
@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-stone-800">
            Impor Data CSV
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Unggah data bahan baku, menu, dan resep untuk dimasukkan
            ke dalam sistem Kedai Kopi Senja.
        </p>
    </div>

    {{-- NOTIFIKASI STATUS DAN VALIDASI IMPOR --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Terjadi kesalahan:</p>

            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $result = session('import_result');
    @endphp

    {{-- RINGKASAN HASIL IMPOR DAN TAUTAN LAPORAN --}}
    @if ($result)
        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-stone-800">
                        Hasil Impor Terakhir
                    </h2>

                    <p class="mt-1 text-sm text-stone-500">
                        Ringkasan data yang diproses sistem.
                    </p>
                </div>

                <a
                    href="{{ route('data-import.report', $result['report_file']) }}"
                    class="rounded-lg bg-stone-800 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-700"
                >
                    Unduh Laporan CSV
                </a>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Bahan Ditambahkan</p>
                    <p class="mt-1 text-2xl font-bold text-stone-800">
                        {{ number_format($result['ingredients_created']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Bahan Sudah Ada</p>
                    <p class="mt-1 text-2xl font-bold text-stone-800">
                        {{ number_format($result['ingredients_existing']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Bahan Dilewati</p>
                    <p class="mt-1 text-2xl font-bold text-red-600">
                        {{ number_format($result['ingredients_skipped']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Menu Ditambahkan</p>
                    <p class="mt-1 text-2xl font-bold text-stone-800">
                        {{ number_format($result['menus_created']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Menu Sudah Ada</p>
                    <p class="mt-1 text-2xl font-bold text-stone-800">
                        {{ number_format($result['menus_existing']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Menu Dilewati</p>
                    <p class="mt-1 text-2xl font-bold text-red-600">
                        {{ number_format($result['menus_skipped']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Detail Resep Ditambahkan</p>
                    <p class="mt-1 text-2xl font-bold text-stone-800">
                        {{ number_format($result['recipe_details_created']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Detail Resep Sudah Ada</p>
                    <p class="mt-1 text-2xl font-bold text-stone-800">
                        {{ number_format($result['recipe_details_existing']) }}
                    </p>
                </div>

                <div class="rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-500">Baris Resep Dilewati</p>
                    <p class="mt-1 text-2xl font-bold text-red-600">
                        {{ number_format($result['recipe_rows_skipped']) }}
                    </p>
                </div>
            </div>

            @if ($result['menus_without_valid_recipe'] > 0)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Ada {{ $result['menus_without_valid_recipe'] }}
                    menu yang belum mempunyai resep valid.
                    Periksa halaman pengelolaan resep.
                </div>
            @else
                <div class="mt-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    Semua menu sudah mempunyai detail resep.
                </div>
            @endif

            <p class="mt-3 text-xs text-stone-500">
                Jumlah baris dalam laporan: {{ number_format($result['report_rows']) }}
            </p>
        </div>
    @endif

    <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-stone-800">
            Unggah File Data
        </h2>

        <p class="mt-1 text-sm text-stone-500">
            Ketiga file wajib diunggah dalam satu proses.
        </p>

        {{-- FORM UNGGAH TIGA FILE CSV --}}
        <form
            action="{{ route('data-import.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-6 space-y-5"
        >
            @csrf

            <div>
                <label class="mb-2 block text-sm font-semibold text-stone-700">
                    1. Data Bahan Baku
                </label>

                <input
                    type="file"
                    name="bahan_csv"
                    accept=".csv,text/csv"
                    required
                    class="block w-full rounded-lg border border-stone-300 p-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:font-semibold file:text-stone-700"
                >

                <p class="mt-1 text-xs text-stone-500">
                    File bahan.csv — berisi kode, nama bahan, satuan,
                    stok awal, dan harga per satuan.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-stone-700">
                    2. Data Menu
                </label>

                <input
                    type="file"
                    name="menu_csv"
                    accept=".csv,text/csv"
                    required
                    class="block w-full rounded-lg border border-stone-300 p-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:font-semibold file:text-stone-700"
                >

                <p class="mt-1 text-xs text-stone-500">
                    File menu.csv — berisi kode menu, nama menu,
                    kategori, dan harga jual.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-stone-700">
                    3. Data Resep
                </label>

                <input
                    type="file"
                    name="resep_csv"
                    accept=".csv,text/csv"
                    required
                    class="block w-full rounded-lg border border-stone-300 p-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:font-semibold file:text-stone-700"
                >

                <p class="mt-1 text-xs text-stone-500">
                    File resep.csv — berisi kode menu, nama bahan,
                    takaran, dan satuan.
                </p>
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                <p class="font-semibold">Perhatikan sebelum mengimpor</p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    <li>Pastikan ketiga file menggunakan format CSV yang sesuai.</li>
                    <li>Kategori menu harus sudah tersedia di sistem.</li>
                    <li>Data yang sudah ada tidak akan ditimpa.</li>
                    <li>Stok bahan yang sudah ada tidak akan diatur ulang.</li>
                    <li>Baris yang tidak valid akan dicatat dalam laporan.</li>
                </ul>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-stone-800 px-5 py-3 font-semibold text-white transition hover:bg-stone-700 sm:w-auto"
            >
                Impor Data CSV
            </button>

        </form>
    </div>
</div>
@endsection
