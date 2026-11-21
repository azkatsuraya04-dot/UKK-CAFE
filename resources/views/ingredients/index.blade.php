
@extends('layouts.app')

@section('title', 'Kelola Bahan - Kedai Kopi Senja')

@section('content')

@php
    $formatQuantity = fn ($value) => rtrim(
        rtrim(number_format((float) $value, 3, ',', '.'), '0'),
        ','
    );

    $formatPrice = fn ($value) => rtrim(
        rtrim(number_format((float) $value, 4, ',', '.'), '0'),
        ','
    );
@endphp

<div class="space-y-6">

        @if (session('supplier_sync_result'))
            @php
                $sync = session('supplier_sync_result');
            @endphp

            <div class="rounded-xl border p-4
                {{ $sync['using_fallback']
                    ? 'border-amber-200 bg-amber-50 text-amber-800'
                    : 'border-green-200 bg-green-50 text-green-800' }}">

                <p class="font-semibold">{{ $sync['message'] }}</p>

                @if ($sync['using_fallback'])
                    <p class="mt-1 text-sm">
                        Harga terakhir yang tersimpan tetap digunakan.
                        Periksa tanggal pembaruan pada tabel bahan.
                    </p>
                @else
                    <div class="mt-2 space-y-1 text-sm">
                        <p>Tanggal data Supplier: {{ $sync['price_date'] }}</p>
                        <p>Harga berhasil diperbarui: {{ $sync['updated'] }}</p>
                        <p>Data dilewati: {{ $sync['skipped'] }}</p>
                    </div>

                    @if (count($sync['skipped_details']) > 0)
                        <ul class="mt-2 list-inside list-disc text-sm">
                            @foreach ($sync['skipped_details'] as $detail)
                                <li>{{ $detail }}</li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            </div>
        @endif

    {{-- JUDUL HALAMAN --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#b06c70]">
                Inventaris
            </p>

            <h2 class="font-serif text-3xl font-bold text-[#4a3035]">
                Kelola Bahan
            </h2>

            <p class="mt-2 text-sm text-[#98797b]">
                Kelola bahan baku dan pantau ketersediaan stok kafe.
            </p>
        </div>

                <div class="flex flex-col gap-2 sm:flex-row">

            <form
                action="{{ route('ingredients.sync-prices') }}"
                method="POST"
            >
                @csrf

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-[#ad626c] px-5 py-3 text-sm font-bold text-[#9c565e] transition hover:bg-[#f8e7e6]"
                >
                    Sinkronisasi Harga Supplier
                </button>
            </form>

            <a
                href="{{ route('ingredients.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#ad626c] px-5 py-3 text-sm font-bold text-white shadow-md shadow-[#ad626c]/15 transition hover:bg-[#a65f65]"
            >
                <span class="text-lg leading-none">+</span>
                Tambah Bahan
            </a>

        </div>

    </div>

    {{-- TABEL BAHAN --}}
    <div class="overflow-hidden rounded-2xl border border-[#ead7d8] bg-[#fff9f7] shadow-sm">

        {{-- SEARCH DAN FILTER --}}
        <div class="flex flex-col gap-3 border-b border-[#f1e3e1] p-5 md:flex-row md:items-center">

            <form action="{{ route('ingredients.index') }}"
                  method="GET"
                  class="flex flex-1 flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg text-[#9a7b80]">
                        ⌕
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari bahan..."
                        class="w-full rounded-xl border border-[#ead6d8] bg-white py-3 pl-11 pr-4 text-sm outline-none transition placeholder:text-[#b8a0a2] focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
                    >
                </div>

                <select
                    name="status"
                    class="rounded-xl border border-[#ead6d8] bg-white px-4 py-3 text-sm text-[#69484c] outline-none focus:border-[#ad626c]"
                >
                    <option value="semua" @selected($status === 'semua')>
                        Status: Semua
                    </option>

                    <option value="menipis" @selected($status === 'menipis')>
                        Menipis
                    </option>

                    <option value="tersedia" @selected($status === 'tersedia')>
                        Tersedia
                    </option>
                </select>

                <button
                    type="submit"
                    class="rounded-xl bg-[#754248] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#8b5058]"
                >
                    Terapkan
                </button>

                @if ($search !== '' || $status !== 'semua')
                    <a href="{{ route('ingredients.index') }}"
                       class="rounded-xl border border-[#ead6d8] px-5 py-3 text-center text-sm font-semibold text-[#79565b] transition hover:bg-[#f8ecea]">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- DATA TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-[#f9efed] text-xs font-bold uppercase tracking-wide text-[#79565b]">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Bahan</th>
                        <th class="px-5 py-4">Stok</th>
                        <th class="px-5 py-4">Satuan</th>
                        <th class="px-5 py-4">Batas Min.</th>
                        <th class="px-5 py-4">Harga/Satuan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f4e8e5]">

                    @forelse ($ingredients as $ingredient)

                        @php
                            $isLowStock = (float) $ingredient->current_stock
                                <= (float) $ingredient->minimum_stock;
                        @endphp

                        <tr class="transition hover:bg-[#fffaf8]">

                            <td class="px-5 py-4 text-[#9a7b80]">
                                {{ $ingredients->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-[#4a3033]">
                                    {{ $ingredient->name }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-medium text-[#4a3033]">
                                {{ $formatQuantity($ingredient->current_stock) }}
                            </td>

                            <td class="px-5 py-4 text-[#94797b]">
                                {{ $ingredient->base_unit }}
                            </td>

                            <td class="px-5 py-4 text-[#94797b]">
                                {{ $formatQuantity($ingredient->minimum_stock) }}
                                {{ $ingredient->base_unit }}
                            </td>

                            <td class="px-5 py-4 text-[#69474b]">
                                @if ($ingredient->unit_price !== null)
                                    <span>
                                        Rp {{ $formatPrice($ingredient->unit_price) }}
                                    </span>

                                    <p class="mt-1 text-xs text-[#98797b]">
                                        @if ($ingredient->price_updated_at)
                                            Diperbarui:
                                            {{ $ingredient->price_updated_at->format('d/m/Y') }}
                                        @else
                                            Belum diperbarui oleh Supplier
                                        @endif
                                    </p>
                                @else
                                    <span class="text-[#a48787]">
                                        Belum tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($isLowStock)
                                    <span class="inline-flex rounded-full bg-[#f8e7e6] px-3 py-1.5 text-xs font-bold text-[#9c565e]">
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#e9efe4] px-3 py-1.5 text-xs font-bold text-[#50684b]">
                                        Tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('ingredients.edit', $ingredient) }}"
                                       title="Edit bahan"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#f8e7e6] text-[#9c565e] transition hover:bg-[#eecbc5]">
                                        <svg class="cafe-line-icon" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="m4 16.5-.8 4.3 4.3-.8L19.8 7.7a2.8 2.8 0 0 0-4-4L4 16.5Z"/>
                                            <path d="m14.5 5 4.5 4.5"/>
                                        </svg>
                                    </a>

                                    <form action="{{ route('ingredients.destroy', $ingredient) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus bahan {{ $ingredient->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus bahan"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#f7dddc] text-[#9d4f58] transition hover:bg-[#eec5c2]"
                                        >
                                            <svg class="cafe-line-icon" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/>
                                            </svg>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">

                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f6e9e6] text-2xl text-[#9b7374]">
                                    ◈
                                </div>

                                <p class="font-semibold text-[#69474b]">
                                    Data bahan belum tersedia
                                </p>

                                <p class="mt-1 text-sm text-[#a48787]">
                                    Tambahkan bahan baku untuk mulai mengelola inventaris.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-[#f1e3e1] px-5 py-4">
            {{ $ingredients->links() }}
        </div>

    </div>

</div>

@endsection
