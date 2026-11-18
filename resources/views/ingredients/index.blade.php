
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
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#b27643]">
                Inventaris
            </p>

            <h2 class="font-serif text-3xl font-bold text-[#432719]">
                Kelola Bahan
            </h2>

            <p class="mt-2 text-sm text-[#987d68]">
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
                    class="inline-flex w-full items-center justify-center rounded-xl border border-[#d6811c] px-5 py-3 text-sm font-bold text-[#a96113] transition hover:bg-[#fff0d9]"
                >
                    Sinkronisasi Harga Supplier
                </button>
            </form>

            <a
                href="{{ route('ingredients.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#d6811c] px-5 py-3 text-sm font-bold text-white shadow-md shadow-[#d6811c]/15 transition hover:bg-[#b96a13]"
            >
                <span class="text-lg leading-none">+</span>
                Tambah Bahan
            </a>

        </div>

    </div>

    {{-- TABEL BAHAN --}}
    <div class="overflow-hidden rounded-2xl border border-[#eadcc9] bg-[#fffdf9] shadow-sm">

        {{-- SEARCH DAN FILTER --}}
        <div class="flex flex-col gap-3 border-b border-[#eee2d3] p-5 md:flex-row md:items-center">

            <form action="{{ route('ingredients.index') }}"
                  method="GET"
                  class="flex flex-1 flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg text-[#ad927b]">
                        ⌕
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari bahan..."
                        class="w-full rounded-xl border border-[#e8dac8] bg-white py-3 pl-11 pr-4 text-sm outline-none transition placeholder:text-[#b9a895] focus:border-[#c47a31] focus:ring-4 focus:ring-[#c47a31]/10"
                    >
                </div>

                <select
                    name="status"
                    class="rounded-xl border border-[#e8dac8] bg-white px-4 py-3 text-sm text-[#654832] outline-none focus:border-[#c47a31]"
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
                    class="rounded-xl bg-[#60391f] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#7b4a28]"
                >
                    Terapkan
                </button>

                @if ($search !== '' || $status !== 'semua')
                    <a href="{{ route('ingredients.index') }}"
                       class="rounded-xl border border-[#e8dac8] px-5 py-3 text-center text-sm font-semibold text-[#77563e] transition hover:bg-[#f8f0e7]">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- DATA TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-[#f8efe3] text-xs font-bold uppercase tracking-wide text-[#78583e]">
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

                <tbody class="divide-y divide-[#f0e6da]">

                    @forelse ($ingredients as $ingredient)

                        @php
                            $isLowStock = (float) $ingredient->current_stock
                                <= (float) $ingredient->minimum_stock;
                        @endphp

                        <tr class="transition hover:bg-[#fdf8f1]">

                            <td class="px-5 py-4 text-[#9b806c]">
                                {{ $ingredients->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-[#493125]">
                                    {{ $ingredient->name }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-medium text-[#493125]">
                                {{ $formatQuantity($ingredient->current_stock) }}
                            </td>

                            <td class="px-5 py-4 text-[#806b59]">
                                {{ $ingredient->base_unit }}
                            </td>

                            <td class="px-5 py-4 text-[#806b59]">
                                {{ $formatQuantity($ingredient->minimum_stock) }}
                                {{ $ingredient->base_unit }}
                            </td>

                            <td class="px-5 py-4 text-[#60432f]">
                                @if ($ingredient->unit_price !== null)
                                    <span>
                                        Rp {{ $formatPrice($ingredient->unit_price) }}
                                    </span>

                                    <p class="mt-1 text-xs text-[#987d68]">
                                        @if ($ingredient->price_updated_at)
                                            Diperbarui:
                                            {{ $ingredient->price_updated_at->format('d/m/Y') }}
                                        @else
                                            Belum diperbarui oleh Supplier
                                        @endif
                                    </p>
                                @else
                                    <span class="text-[#ad9a88]">
                                        Belum tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($isLowStock)
                                    <span class="inline-flex rounded-full bg-[#fff0d5] px-3 py-1.5 text-xs font-bold text-[#a96113]">
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#e4f3e5] px-3 py-1.5 text-xs font-bold text-[#397548]">
                                        Tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('ingredients.edit', $ingredient) }}"
                                       title="Edit bahan"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fff0d9] text-[#a96113] transition hover:bg-[#f9dfb5]">
                                        ✎
                                    </a>

                                    <form action="{{ route('ingredients.destroy', $ingredient) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus bahan {{ $ingredient->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus bahan"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#fde8e5] text-[#bd493a] transition hover:bg-[#f8d1cb]"
                                        >
                                            🗑
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">

                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#f6eadb] text-2xl text-[#9b704c]">
                                    ◈
                                </div>

                                <p class="font-semibold text-[#60432f]">
                                    Data bahan belum tersedia
                                </p>

                                <p class="mt-1 text-sm text-[#a58e7a]">
                                    Tambahkan bahan baku untuk mulai mengelola inventaris.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-[#eee2d3] px-5 py-4">
            {{ $ingredients->links() }}
        </div>

    </div>

</div>

@endsection
