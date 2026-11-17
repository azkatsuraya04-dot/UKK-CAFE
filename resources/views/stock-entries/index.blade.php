
@extends('layouts.app')

@section('title', 'Stok Masuk - Kedai Kopi Senja')

@section('content')
<div class="space-y-6">

    {{-- JUDUL HALAMAN --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-amber-700">Pengelolaan Persediaan</p>
            <h1 class="text-2xl font-bold text-stone-800">Stok Masuk</h1>
            <p class="mt-1 text-sm text-stone-500">
                Catat pembelian bahan dan pantau riwayat penambahan stok.
            </p>
        </div>

        <a href="{{ route('stock-entries.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-amber-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-900">
            + Catat Stok Masuk
        </a>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Total Riwayat Stok Masuk</p>
            <p class="mt-2 text-2xl font-bold text-stone-800">
                {{ number_format($totalEntries, 0, ',', '.') }}
                <span class="text-sm font-normal text-stone-500">catatan</span>
            </p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Stok Masuk Hari Ini</p>
            <p class="mt-2 text-2xl font-bold text-green-700">
                {{ number_format($todayEntries, 0, ',', '.') }}
                <span class="text-sm font-normal text-stone-500">catatan</span>
            </p>
        </div>

    </div>

    {{-- PENCARIAN --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5">

        <form action="{{ route('stock-entries.index') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <div class="flex-1">
                <label for="search" class="mb-2 block text-sm font-medium text-stone-700">
                    Cari Bahan
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau kode bahan..."
                    class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-amber-700 focus:ring-2 focus:ring-amber-100">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="rounded-xl bg-stone-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-900">
                    Cari
                </button>

                <a href="{{ route('stock-entries.index') }}"
                   class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-600 transition hover:bg-stone-50">
                    Atur Ulang
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

        <div class="border-b border-stone-100 px-5 py-4">
            <h2 class="font-semibold text-stone-800">Riwayat Penambahan Stok</h2>
            <p class="mt-1 text-xs text-stone-500">
                Semua jumlah ditampilkan dalam satuan dasar bahan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Tanggal Pembelian</th>
                        <th class="px-5 py-4">Bahan</th>
                        <th class="px-5 py-4">Jumlah Masuk</th>
                        <th class="px-5 py-4">Dicatat Oleh</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($entries as $index => $entry)
                        <tr class="transition hover:bg-amber-50/40">

                            <td class="px-5 py-4 text-stone-500">
                                {{ $entries->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ \Illuminate\Support\Carbon::parse($entry->entry_date)->locale('id')->translatedFormat('d F Y') }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-stone-800">
                                    {{ $entry->ingredient->name ?? 'Bahan tidak ditemukan' }}
                                </p>

                                @if($entry->ingredient)
                                    <p class="mt-1 text-xs text-stone-500">
                                        {{ $entry->ingredient->supplier_code ?? 'Tanpa kode' }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-green-700">
                                    +{{ number_format((float) $entry->quantity, 3, ',', '.') }}
                                    {{ $entry->ingredient->base_unit ?? '' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $entry->recordedBy->name ?? 'Pengguna tidak ditemukan' }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-medium text-stone-600">
                                    Belum ada riwayat stok masuk.
                                </p>
                                <p class="mt-1 text-xs text-stone-400">
                                    Catat pembelian bahan untuk memulai riwayat persediaan.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- NAVIGASI HALAMAN --}}
        @if($entries->hasPages())
            <div class="border-t border-stone-100 px-5 py-4">
                {{ $entries->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
