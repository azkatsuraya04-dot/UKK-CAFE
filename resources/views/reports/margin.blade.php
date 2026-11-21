
@extends('layouts.app')

@section('title', 'Laporan Margin Menu')

@section('content')

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <h1 class="text-2xl font-bold text-stone-800">
            Laporan Margin per Menu
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Perhitungan harga pokok produksi dan margin setiap menu berdasarkan resep.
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
            class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100"
        >
            Bahan Menipis
        </a>

        <a
            href="{{ route('reports.margin.index') }}"
            class="rounded-lg bg-[#795056] px-4 py-2 text-sm font-semibold text-white"
        >
            Margin per Menu
        </a>

    </div>

    {{-- TABEL MARGIN --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

        <div class="border-b border-stone-200 p-5">

            <h2 class="font-semibold text-stone-800">
                Rincian HPP dan Margin
            </h2>

            <p class="mt-1 text-sm text-stone-500">
                HPP dihitung dari total biaya seluruh bahan dalam satu resep.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-stone-50 text-stone-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>

                        <th class="px-5 py-4 font-semibold">Kode Menu</th>

                        <th class="px-5 py-4 font-semibold">Nama Menu</th>

                        <th class="px-5 py-4 text-right font-semibold">
                            Harga Jual
                        </th>

                        <th class="px-5 py-4 text-right font-semibold">
                            HPP
                        </th>

                        <th class="px-5 py-4 text-right font-semibold">
                            Margin
                        </th>

                        <th class="px-5 py-4 text-center font-semibold">
                            Keterangan
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse ($menus as $index => $menu)

                        <tr class="hover:bg-stone-50">

                            <td class="px-5 py-4 text-stone-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-700">
                                {{ $menu->code }}
                            </td>

                            <td class="px-5 py-4 text-stone-800">
                                {{ $menu->name }}
                            </td>

                            <td class="px-5 py-4 text-right text-stone-700">
                                Rp{{ number_format((float) $menu->selling_price, 2, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right text-stone-700">
                                @if ($menu->hpp_total !== null)
                                    Rp{{ number_format($menu->hpp_total, 2, ',', '.') }}
                                @else
                                    <span class="text-stone-400">Belum tersedia</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right font-semibold">
                                @if ($menu->margin !== null)
                                    Rp{{ number_format($menu->margin, 2, ',', '.') }}
                                @else
                                    <span class="text-stone-400">-</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">

                                @if ($menu->hpp_status === 'Dapat dihitung')

                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Dapat dihitung
                                    </span>

                                @else

                                    <div class="text-xs font-medium text-amber-700">
                                        {{ $menu->hpp_status }}

                                        @if (!empty($menu->hpp_missing_prices))
                                            <p class="mt-1 text-stone-500">
                                                {{ implode(', ', $menu->hpp_missing_prices) }}
                                            </p>
                                        @endif
                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-stone-500">
                                Belum ada data menu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
