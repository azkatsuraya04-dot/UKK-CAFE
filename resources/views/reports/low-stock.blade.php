
@extends('layouts.app')

@section('title', 'Laporan Bahan Menipis')

@section('content')

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <h1 class="text-2xl font-bold text-stone-800">
            Laporan Bahan Menipis
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Daftar bahan baku dengan stok saat ini sama dengan atau kurang dari batas minimum.
        </p>
    </div>

    {{-- NAVIGASI LAPORAN --}}
    <div class="flex flex-wrap gap-2">
        <a
            href="{{ route('reports.sales.index') }}"
            class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
        >
            Penjualan per Menu
        </a>

        <a
            href="{{ route('reports.low-stock.index') }}"
            class="rounded-lg bg-[#795056] px-4 py-2 text-sm font-semibold text-white"
        >
            Bahan Menipis
        </a>

        <a
            href="{{ route('reports.margin.index') }}"
            class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
        >
            Margin per Menu
        </a>
    </div>

    {{-- DAFTAR BAHAN --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

        <div class="border-b border-stone-200 p-5">
            <h2 class="font-semibold text-stone-800">
                Daftar Bahan Menipis
            </h2>

            <p class="mt-1 text-sm text-stone-500">
                Total bahan menipis:
                <span class="font-semibold text-stone-800">
                    {{ $ingredients->count() }} bahan
                </span>
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-stone-50 text-stone-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">
                            No.
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Nama Bahan
                        </th>

                        <th class="px-5 py-4 text-right font-semibold">
                            Stok Saat Ini
                        </th>

                        <th class="px-5 py-4 text-right font-semibold">
                            Batas Minimum
                        </th>

                        <th class="px-5 py-4 text-center font-semibold">
                            Satuan Dasar
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse ($ingredients as $index => $ingredient)

                        <tr class="hover:bg-stone-50">

                            <td class="px-5 py-4 text-stone-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-800">
                                {{ $ingredient->name }}
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-red-600">
                                {{ number_format((float) $ingredient->current_stock, 3, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right text-stone-700">
                                {{ number_format((float) $ingredient->minimum_stock, 3, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-center text-stone-700">
                                {{ $ingredient->base_unit }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-stone-500"
                            >
                                Tidak ada bahan yang mencapai batas minimum stok.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
