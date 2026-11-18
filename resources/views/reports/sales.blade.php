
@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <h1 class="text-2xl font-bold text-stone-800">
            Laporan Penjualan per Menu
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Rekapitulasi jumlah menu terjual dan total penjualan berdasarkan periode.
        </p>
    </div>


    {{-- NAVIGASI LAPORAN --}}
    <div class="flex flex-wrap gap-2">
        <a
            href="{{ route('reports.sales.index') }}"
            class="rounded-lg bg-[#6b422b] px-4 py-2 text-sm font-semibold text-white"
        >
            Penjualan per Menu
        </a>

        <a
            href="{{ route('reports.low-stock.index') }}"
            class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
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

    {{-- FILTER PERIODE --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">

        <h2 class="mb-4 font-semibold text-stone-800">
            Filter Periode
        </h2>

        <form
            action="{{ route('reports.sales.index') }}"
            method="GET"
            class="flex flex-wrap items-end gap-4"
        >

            <div>
                <label
                    for="start_date"
                    class="mb-2 block text-sm font-medium text-stone-700"
                >
                    Tanggal Awal
                </label>

                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                    required
                    class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-amber-600 focus:outline-none"
                >
            </div>

            <div>
                <label
                    for="end_date"
                    class="mb-2 block text-sm font-medium text-stone-700"
                >
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                    required
                    min="{{ $startDate }}"
                    class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-amber-600 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="rounded-lg bg-[#6b422b] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#54321f]"
            >
                Tampilkan Laporan
            </button>

            <a
                href="{{ route('reports.sales.index') }}"
                class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-100"
            >
                Reset
            </a>

        </form>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">
                Total Menu Terjual
            </p>

            <p class="mt-2 text-2xl font-bold text-stone-800">
                {{ number_format($totalQuantity, 0, ',', '.') }}
                <span class="text-sm font-normal text-stone-500">
                    porsi
                </span>
            </p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">
                Total Penjualan
            </p>

            <p class="mt-2 text-2xl font-bold text-[#8b572a]">
                Rp{{ number_format($totalSales, 0, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- TABEL LAPORAN --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

        <div class="border-b border-stone-200 p-5">

            <h2 class="font-semibold text-stone-800">
                Rincian Penjualan
            </h2>

            <p class="mt-1 text-sm text-stone-500">
                Periode
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                sampai
                {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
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
                            Kode Menu
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Nama Menu
                        </th>

                        <th class="px-5 py-4 text-center font-semibold">
                            Jumlah Terjual
                        </th>

                        <th class="px-5 py-4 text-right font-semibold">
                            Total Penjualan
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse ($sales as $index => $item)

                        <tr class="hover:bg-stone-50">

                            <td class="px-5 py-4 text-stone-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-700">
                                {{ $item->code }}
                            </td>

                            <td class="px-5 py-4 text-stone-800">
                                {{ $item->name }}
                            </td>

                            <td class="px-5 py-4 text-center text-stone-700">
                                {{ number_format($item->total_quantity, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-stone-800">
                                Rp{{ number_format((float) $item->total_sales, 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-stone-500"
                            >
                                Tidak ada penjualan pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                @if ($sales->isNotEmpty())
                    <tfoot class="border-t-2 border-stone-200 bg-stone-50">

                        <tr>
                            <td
                                colspan="3"
                                class="px-5 py-4 font-bold text-stone-800"
                            >
                                Total
                            </td>

                            <td class="px-5 py-4 text-center font-bold text-stone-800">
                                {{ number_format($totalQuantity, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right font-bold text-[#8b572a]">
                                Rp{{ number_format($totalSales, 0, ',', '.') }}
                            </td>
                        </tr>

                    </tfoot>
                @endif

            </table>

        </div>

    </div>

</div>

@endsection
