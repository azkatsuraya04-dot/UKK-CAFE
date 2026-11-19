
@extends('layouts.app')

@section('title', 'Laporan Penjualan per Menu')

@section('content')

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <h1 class="text-2xl font-bold text-stone-800">
            Laporan Penjualan per Menu
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Lihat jumlah menu terjual dan pendapatan berdasarkan menu dan periode.
        </p>
    </div>

    {{-- NAVIGASI LAPORAN --}}
    <div class="flex flex-wrap gap-2">

        <a
            href="{{ route('reports.sales.index') }}"
            class="rounded-lg bg-[#6b422b] px-4 py-2 text-sm font-semibold text-white">
            Penjualan per Menu
        </a>

        <a
            href="{{ route('reports.low-stock.index') }}"
            class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100">
            Bahan Menipis
        </a>

        <a
            href="{{ route('reports.margin.index') }}"
            class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100">
            Margin per Menu
        </a>

    </div>

    {{-- FILTER LAPORAN --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">

        <h2 class="mb-4 font-semibold text-stone-800">
            Filter Laporan
        </h2>

        <form
            action="{{ route('reports.sales.index') }}"
            method="GET"
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 items-end">

            {{-- PILIH MENU --}}
            <div>
                <label
                    for="menu_id"
                    class="mb-2 block text-sm font-medium text-stone-700">
                    Pilih Menu
                </label>

                <select
                    name="menu_id"
                    id="menu_id"
                    class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm">

                    <option value="">Semua Menu</option>

                    @foreach($menus as $menu)
                        <option
                            value="{{ $menu->id }}"
                            @selected((string) ($selectedMenuId ?? '') === (string) $menu->id)>

                            {{ $menu->code }} - {{ $menu->name }}

                        </option>
                    @endforeach

                </select>
            </div>

            {{-- TANGGAL AWAL --}}
            <div>
                <label
                    for="start_date"
                    class="mb-2 block text-sm font-medium text-stone-700">
                    Tanggal Awal
                </label>

                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="{{ $startDate }}"
                    required
                    class="w-full rounded-lg border border-stone-300 px-3 py-2.5 text-sm">
            </div>

            {{-- TANGGAL AKHIR --}}
            <div>
                <label
                    for="end_date"
                    class="mb-2 block text-sm font-medium text-stone-700">
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    value="{{ $endDate }}"
                    min="{{ $startDate }}"
                    required
                    class="w-full rounded-lg border border-stone-300 px-3 py-2.5 text-sm">
            </div>

            {{-- TOMBOL --}}
            <div class="flex gap-2">

                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-[#6b422b] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#54321f]">
                    Tampilkan
                </button>

                <a
                    href="{{ route('reports.sales.index') }}"
                    class="rounded-lg border border-stone-300 px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-100">
                    Reset
                </a>

            </div>

        </form>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    {{-- INFORMASI FILTER --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">

        <p class="text-sm text-amber-900">
            @if($selectedMenu)
                Menampilkan laporan khusus:

                <strong>
                    {{ $selectedMenu->code }} - {{ $selectedMenu->name }}
                </strong>
            @else
                Menampilkan laporan seluruh menu.
            @endif
        </p>

        <p class="mt-1 text-xs text-amber-800">
            Periode:
            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            sampai
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </p>

    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">

            <p class="text-sm text-stone-500">
                {{ $selectedMenu ? 'Total Terjual' : 'Total Seluruh Menu Terjual' }}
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
                {{ $selectedMenu ? 'Total Pendapatan Menu' : 'Total Seluruh Penjualan' }}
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
                @if($selectedMenu)
                    Data penjualan {{ $selectedMenu->name }}
                @else
                    Data penjualan seluruh menu
                @endif
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-stone-50 text-stone-600">

                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Kode Menu</th>
                        <th class="px-5 py-4 font-semibold">Nama Menu</th>
                        <th class="px-5 py-4 text-center font-semibold">Jumlah Terjual</th>
                        <th class="px-5 py-4 text-right font-semibold">Total Penjualan</th>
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
                                porsi
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-stone-800">
                                Rp{{ number_format((float) $item->total_sales, 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-stone-500">

                                @if($selectedMenu)
                                    Belum ada penjualan untuk menu ini pada periode yang dipilih.
                                @else
                                    Tidak ada penjualan pada periode ini.
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

                @if ($sales->isNotEmpty())

                    <tfoot class="border-t-2 border-stone-200 bg-stone-50">

                        <tr>

                            <td
                                colspan="3"
                                class="px-5 py-4 font-bold text-stone-800">
                                Total
                            </td>

                            <td class="px-5 py-4 text-center font-bold text-stone-800">
                                {{ number_format($totalQuantity, 0, ',', '.') }}
                                porsi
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
