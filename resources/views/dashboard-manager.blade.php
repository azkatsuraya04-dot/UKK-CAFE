@extends('layouts.app')

@section('title', 'Dashboard Manajer - Kedai Kopi Senja')

@section('content')
<div class="space-y-7">

    {{-- JUDUL --}}
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-amber-700">
            Dashboard
        </p>

        <h1 class="font-serif text-3xl font-bold text-[#4a3035]">
            Selamat Datang, Manajer!
        </h1>

        <p class="mt-2 text-sm text-stone-500">
            Pantau dan kelola operasional Kedai Kopi Senja dari satu tempat.
        </p>
    </div>

    {{-- SAMBUTAN --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#754248] to-[#af777b] p-7 text-white shadow-lg">
        <p class="text-sm text-amber-100">Kedai Kopi Senja</p>

        <h2 class="mt-3 font-serif text-2xl font-bold">
            Kelola kedai dengan lebih mudah.
        </h2>

        <p class="mt-2 max-w-xl text-sm leading-6 text-[#f1dcda]">
            Atur menu, komposisi resep, persediaan bahan, dan pantau perkembangan kedai.
        </p>

        <a href="{{ route('menus.index') }}"
           class="mt-5 inline-flex rounded-lg bg-white px-4 py-2.5 text-xs font-bold text-[#754248] transition hover:bg-amber-50">
            Kelola Menu
        </a>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <a href="{{ route('menus.index') }}"
           class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-800">
                <svg class="cafe-line-icon h-6 w-6" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 9h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9Z"/>
                    <path d="M17 11h1.5a2.5 2.5 0 0 1 0 5H17M7 6c0-1.2 1.2-1.5 1.2-2.8M12 6c0-1.2 1.2-1.5 1.2-2.8"/>
                </svg>
            </div>

            <p class="text-sm text-stone-500">Jumlah Menu</p>

            <p class="mt-1 text-3xl font-bold text-stone-800">
                {{ $totalMenus }}
            </p>

            <p class="mt-3 text-xs font-semibold text-amber-800">
                Kelola menu →
            </p>
        </a>

        <a href="{{ route('ingredients.index') }}"
           class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-800">
                <svg class="cafe-line-icon h-6 w-6" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m3.5 7 8.5-4 8.5 4v10L12 21l-8.5-4V7Z"/>
                    <path d="m3.8 7.2 8.2 4 8.2-4M12 11.2V21M8 5l8.4 4"/>
                </svg>
            </div>

            <p class="text-sm text-stone-500">Jumlah Bahan</p>

            <p class="mt-1 text-3xl font-bold text-stone-800">
                {{ $totalIngredients }}
            </p>

            <p class="mt-3 text-xs font-semibold text-amber-800">
                Kelola bahan →
            </p>
        </a>

        <a href="{{ route('recipes.index') }}"
           class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-green-100 text-xl text-green-800">
                <svg class="cafe-line-icon h-6 w-6" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M8 5.5h8M9 3.5h6a1 1 0 0 1 1 1v2H8v-2a1 1 0 0 1 1-1Z"/>
                    <rect x="5" y="5.5" width="14" height="16" rx="2"/>
                    <path d="M8.5 11h7M8.5 15h7"/>
                </svg>
            </div>

            <p class="text-sm text-stone-500">Menu Memiliki Resep</p>

            <p class="mt-1 text-3xl font-bold text-stone-800">
                {{ $menusWithRecipes }}
            </p>

            <p class="mt-3 text-xs font-semibold text-amber-800">
                Kelola resep →
            </p>
        </a>

        <a href="{{ route('ingredients.index', ['status' => 'menipis']) }}"
           class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-red-100 text-xl text-red-700">
                <svg class="cafe-line-icon h-6 w-6" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 22 20H2L12 3Z"/>
                    <path d="M12 9v5M12 17.2v.1"/>
                </svg>
            </div>

            <p class="text-sm text-stone-500">Bahan Menipis</p>

            <p class="mt-1 text-3xl font-bold text-stone-800">
                {{ $lowStockIngredients }}
            </p>

            <p class="mt-3 text-xs font-semibold text-amber-800">
                Periksa persediaan →
            </p>
        </a>

    </div>

    {{-- AKSES CEPAT --}}
    <div>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-stone-800">Pengelolaan Kafe</h2>
            <p class="mt-1 text-sm text-stone-500">
                Pilih fitur yang ingin dikelola.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <a href="{{ route('menus.index') }}"
               class="rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-amber-400 hover:shadow-md">
                <h3 class="font-bold text-stone-800">Data Menu</h3>
                <p class="mt-2 text-sm text-stone-500">
                    Tambah, ubah, dan nonaktifkan menu kafe.
                </p>
                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Buka Menu →
                </p>
            </a>

            <a href="{{ route('recipes.index') }}"
               class="rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-amber-400 hover:shadow-md">
                <h3 class="font-bold text-stone-800">Data Resep</h3>
                <p class="mt-2 text-sm text-stone-500">
                    Atur bahan dan takaran serta lihat HPP dan margin.
                </p>
                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Buka Resep →
                </p>
            </a>

            <a href="{{ route('ingredients.index') }}"
               class="rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-amber-400 hover:shadow-md">
                <h3 class="font-bold text-stone-800">Data Bahan</h3>
                <p class="mt-2 text-sm text-stone-500">
                    Kelola informasi dan batas minimum bahan baku.
                </p>
                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Buka Bahan →
                </p>
            </a>

            <a href="{{ route('stock-entries.create') }}"
               class="rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-amber-400 hover:shadow-md">
                <h3 class="font-bold text-stone-800">Catat Stok Masuk</h3>
                <p class="mt-2 text-sm text-stone-500">
                    Catat pembelian bahan dan tambahkan persediaan.
                </p>
                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Catat Stok →
                </p>
            </a>

            <a href="{{ route('stock-entries.index') }}"
               class="rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-amber-400 hover:shadow-md">
                <h3 class="font-bold text-stone-800">Riwayat Stok Masuk</h3>
                <p class="mt-2 text-sm text-stone-500">
                    Lihat catatan pembelian dan penambahan stok.
                </p>
                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Lihat Riwayat →
                </p>
            </a>

        </div>
    </div>

    {{-- RIWAYAT STOK TERBARU --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

        <div class="flex items-center justify-between gap-3 border-b border-stone-100 px-5 py-4">
            <div>
                <h2 class="font-bold text-stone-800">Stok Masuk Terbaru</h2>
                <p class="mt-1 text-xs text-stone-500">
                    {{ $todayStockEntries }} pencatatan stok masuk hari ini.
                </p>
            </div>

            <a href="{{ route('stock-entries.index') }}"
               class="text-xs font-semibold text-amber-800 hover:underline">
                Lihat Semua
            </a>
        </div>

        <div class="divide-y divide-stone-100">

            @forelse($latestStockEntries as $entry)
                <div class="flex items-center justify-between gap-4 px-5 py-4">

                    <div>
                        <p class="font-semibold text-sm text-stone-800">
                            {{ $entry->ingredient->name ?? 'Bahan tidak ditemukan' }}
                        </p>

                        <p class="mt-1 text-xs text-stone-500">
                            {{ \Illuminate\Support\Carbon::parse($entry->entry_date)->locale('id')->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <p class="shrink-0 text-sm font-bold text-green-700">
                        +{{ number_format((float) $entry->quantity, 3, ',', '.') }}
                        {{ $entry->ingredient->base_unit ?? '' }}
                    </p>

                </div>
            @empty
                <div class="px-5 py-8 text-center text-sm text-stone-500">
                    Belum ada pencatatan stok masuk.
                </div>
            @endforelse

        </div>
    </div>

</div>
@endsection