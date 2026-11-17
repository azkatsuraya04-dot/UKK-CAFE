
@extends('layouts.app')

@section('title', 'Data Resep - Kedai Kopi Senja')

@section('content')
<div class="space-y-6">

    {{-- JUDUL HALAMAN --}}
    <div>
        <p class="text-sm font-medium text-amber-700">Pengelolaan Kafe</p>
        <h1 class="text-2xl font-bold text-stone-800">Data Resep</h1>
        <p class="mt-1 text-sm text-stone-500">
            Kelola komposisi bahan dan pantau biaya pokok setiap menu.
        </p>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Jumlah Menu</p>
            <p class="mt-2 text-2xl font-bold text-stone-800">
                {{ $totalMenus }}
            </p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Menu Memiliki Resep</p>
            <p class="mt-2 text-2xl font-bold text-green-700">
                {{ $menusWithRecipes }}
            </p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Menu Belum Memiliki Resep</p>
            <p class="mt-2 text-2xl font-bold text-amber-700">
                {{ $menusWithoutRecipes }}
            </p>
        </div>

    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- DAFTAR RESEP --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

        <div class="border-b border-stone-100 px-5 py-4">
            <h2 class="font-semibold text-stone-800">Daftar Komposisi Menu</h2>
            <p class="mt-1 text-xs text-stone-500">
                HPP dihitung berdasarkan harga bahan terbaru yang tersimpan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Menu</th>
                        <th class="px-5 py-4">Nama Menu</th>
                        <th class="px-5 py-4">Jumlah Bahan</th>
                        <th class="px-5 py-4">Harga Jual</th>
                        <th class="px-5 py-4">HPP</th>
                        <th class="px-5 py-4">Margin</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($menus as $index => $menu)
                        @php
                            $details = $menu->recipe?->recipeDetails ?? collect();
                            $hasRecipe = $details->isNotEmpty();
                        @endphp

                        <tr class="transition hover:bg-amber-50/40">

                            <td class="px-5 py-4 text-stone-500">
                                {{ $menus->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-700">
                                {{ $menu->code }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-stone-800">
                                    {{ $menu->name }}
                                </p>
                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $menu->category->name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @if($hasRecipe)
                                    <span class="font-medium text-stone-700">
                                        {{ $details->count() }} bahan
                                    </span>
                                @else
                                    <span class="text-xs text-amber-700">
                                        Belum ada resep
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-700">
                                Rp{{ number_format((float) $menu->selling_price, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($menu->hpp_total !== null)
                                    <span class="font-semibold text-stone-800">
                                        Rp{{ number_format($menu->hpp_total, 2, ',', '.') }}
                                    </span>
                                @elseif(!$hasRecipe)
                                    <span class="text-xs text-amber-700">
                                        Belum tersedia
                                    </span>
                                @else
                                    <span class="text-xs text-red-600">
                                        Harga bahan belum lengkap
                                    </span>
                                    @if(!empty($menu->hpp_missing_prices))
                                        <p class="mt-1 max-w-[180px] text-xs text-stone-500">
                                            {{ implode(', ', $menu->hpp_missing_prices) }}
                                        </p>
                                    @endif
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($menu->margin !== null)
                                    <span class="font-semibold {{ $menu->margin >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                        Rp{{ number_format($menu->margin, 2, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-xs text-stone-400">Belum tersedia</span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('recipes.edit', $menu) }}"
                                   class="inline-flex rounded-lg border border-amber-300 px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-50">
                                    Atur Resep
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-stone-500">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if($menus->hasPages())
            <div class="border-t border-stone-100 px-5 py-4">
                {{ $menus->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
