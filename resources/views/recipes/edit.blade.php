
@extends('layouts.app')

@section('title', 'Atur Resep - Kedai Kopi Senja')

@section('content')
@php
    $formDetails = old(
        'ingredients',
        $recipeDetails->map(fn ($detail) => [
            'ingredient_id' => $detail->ingredient_id,
            'quantity' => $detail->quantity,
        ])->values()->all()
    );

    if (empty($formDetails)) {
        $formDetails = [
            ['ingredient_id' => '', 'quantity' => '']
        ];
    }

    $nextIndex = max(array_keys($formDetails)) + 1;
@endphp

<div class="mx-auto max-w-4xl space-y-6">

    {{-- JUDUL --}}
    <div>
        <a href="{{ route('recipes.index') }}"
           class="text-sm font-medium text-amber-800 hover:text-amber-950">
            ← Kembali ke Daftar Resep
        </a>

        <h1 class="mt-3 text-2xl font-bold text-stone-800">
            Atur Resep Menu
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Atur komposisi bahan untuk setiap porsi menu.
        </p>
    </div>

    {{-- INFORMASI MENU --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-stone-500">
                    Menu yang dipilih
                </p>

                <h2 class="mt-1 text-xl font-bold text-stone-800">
                    {{ $menu->name }}
                </h2>

                <p class="mt-1 text-sm text-stone-500">
                    {{ $menu->code }} · {{ $menu->category->name ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-amber-50 px-5 py-3">
                <p class="text-xs text-amber-800">Harga Jual</p>
                <p class="mt-1 text-lg font-bold text-amber-900">
                    Rp{{ number_format((float) $menu->selling_price, 0, ',', '.') }}
                </p>
            </div>

        </div>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali data resep:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM RESEP --}}
    <form action="{{ route('recipes.update', $menu) }}"
          method="POST"
          id="recipe-form">

        @csrf
        @method('PUT')

        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

            <div class="flex flex-col gap-3 border-b border-stone-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-stone-800">
                        Komposisi Bahan
                    </h2>
                    <p class="mt-1 text-xs text-stone-500">
                        Satu menu harus memiliki minimal satu bahan.
                    </p>
                </div>

                <button
                    type="button"
                    id="add-ingredient"
                    class="rounded-xl bg-amber-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-900">
                    + Tambah Bahan
                </button>
            </div>

            <div class="space-y-4 p-5">

                <div id="ingredient-rows" data-next-index="{{ $nextIndex }}">

                    @foreach($formDetails as $index => $detail)

                        <div class="recipe-row rounded-xl border border-stone-200 bg-stone-50 p-4"
                             data-recipe-row>

                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-semibold text-stone-700">
                                    Bahan Resep
                                </p>

                                <button
                                    type="button"
                                    data-remove-row
                                    class="text-xs font-semibold text-red-600 hover:text-red-800">
                                    Hapus
                                </button>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-stone-700">
                                        Nama Bahan
                                    </label>

                                    <select
                                        name="ingredients[{{ $index }}][ingredient_id]"
                                        data-ingredient-select
                                        required
                                        class="w-full rounded-xl border border-stone-300 bg-white px-3 py-3 text-sm outline-none focus:border-amber-700 focus:ring-2 focus:ring-amber-100">

                                        <option value="">Pilih bahan</option>

                                        @foreach($ingredients as $ingredient)
                                            <option
                                                value="{{ $ingredient->id }}"
                                                data-unit="{{ $ingredient->base_unit }}"
                                                data-stock="{{ $ingredient->current_stock }}"
                                                data-price="{{ $ingredient->unit_price ?? '' }}"
                                                @selected((string) ($detail['ingredient_id'] ?? '') === (string) $ingredient->id)>

                                                {{ $ingredient->name }} ({{ $ingredient->base_unit }})
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-stone-700">
                                        Takaran per Porsi
                                    </label>

                                    <div class="flex overflow-hidden rounded-xl border border-stone-300 bg-white focus-within:border-amber-700">
                                        <input
                                            type="number"
                                            name="ingredients[{{ $index }}][quantity]"
                                            data-quantity
                                            value="{{ $detail['quantity'] ?? '' }}"
                                            min="0.001"
                                            max="99999999999.999"
                                            step="0.001"
                                            placeholder="Contoh: 18"
                                            required
                                            class="w-full min-w-0 border-0 px-3 py-3 text-sm outline-none focus:ring-0">

                                        <span
                                            data-unit-label
                                            class="flex min-w-14 items-center justify-center bg-stone-100 px-3 text-sm text-stone-600">
                                            -
                                        </span>
                                    </div>
                                </div>

                            </div>

                            <div data-ingredient-info
                                 class="mt-3 rounded-lg bg-white px-3 py-3 text-xs text-stone-500">
                                Pilih bahan untuk melihat stok dan harga terbarunya.
                            </div>

                        </div>

                    @endforeach

                </div>

                @if($ingredients->isEmpty())
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        Belum ada bahan yang tersedia. Tambahkan bahan terlebih dahulu melalui menu Bahan.
                    </div>
                @endif

            </div>

            {{-- INFORMASI --}}
            <div class="border-t border-stone-100 bg-amber-50/60 p-5">
                <p class="text-sm font-semibold text-amber-900">
                    Informasi Perhitungan
                </p>
                <p class="mt-2 text-xs leading-relaxed text-amber-800">
                    Takaran dimasukkan berdasarkan satuan dasar bahan, yaitu gram (g),
                    mililiter (ml), atau buah (pcs). HPP dihitung dari takaran dikalikan
                    harga terbaru bahan yang tersimpan.
                </p>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap justify-end gap-3 border-t border-stone-100 px-5 py-5">

                <a href="{{ route('recipes.index') }}"
                   class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-600 hover:bg-stone-50">
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-amber-800 px-6 py-3 text-sm font-semibold text-white transition hover:bg-amber-900">
                    Simpan Resep
                </button>

            </div>

        </div>
    </form>

</div>

{{-- CETAK BARIS BAHAN TAMBAHAN --}}
<template id="ingredient-row-template">
    <div class="recipe-row rounded-xl border border-stone-200 bg-stone-50 p-4"
         data-recipe-row>

        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-semibold text-stone-700">
                Bahan Resep
            </p>

            <button
                type="button"
                data-remove-row
                class="text-xs font-semibold text-red-600 hover:text-red-800">
                Hapus
            </button>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Nama Bahan
                </label>

                <select
                    name="ingredients[INDEX][ingredient_id]"
                    data-ingredient-select
                    required
                    class="w-full rounded-xl border border-stone-300 bg-white px-3 py-3 text-sm outline-none focus:border-amber-700">

                    <option value="">Pilih bahan</option>

                    @foreach($ingredients as $ingredient)
                        <option
                            value="{{ $ingredient->id }}"
                            data-unit="{{ $ingredient->base_unit }}"
                            data-stock="{{ $ingredient->current_stock }}"
                            data-price="{{ $ingredient->unit_price ?? '' }}">

                            {{ $ingredient->name }} ({{ $ingredient->base_unit }})
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Takaran per Porsi
                </label>

                <div class="flex overflow-hidden rounded-xl border border-stone-300 bg-white">
                    <input
                        type="number"
                        name="ingredients[INDEX][quantity]"
                        data-quantity
                        min="0.001"
                        max="99999999999.999"
                        step="0.001"
                        placeholder="Contoh: 18"
                        required
                        class="w-full min-w-0 border-0 px-3 py-3 text-sm outline-none focus:ring-0">

                    <span
                        data-unit-label
                        class="flex min-w-14 items-center justify-center bg-stone-100 px-3 text-sm text-stone-600">
                        -
                    </span>
                </div>
            </div>

        </div>

        <div data-ingredient-info
             class="mt-3 rounded-lg bg-white px-3 py-3 text-xs text-stone-500">
            Pilih bahan untuk melihat stok dan harga terbarunya.
        </div>

    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('ingredient-rows');
    const template = document.getElementById('ingredient-row-template');
    const addButton = document.getElementById('add-ingredient');

    if (!container || !template || !addButton) {
        return;
    }

    let nextIndex = Number(container.dataset.nextIndex || 0);

    function updateIngredientInfo(row) {
        const select = row.querySelector('[data-ingredient-select]');
        const unitLabel = row.querySelector('[data-unit-label]');
        const info = row.querySelector('[data-ingredient-info]');

        const option = select.options[select.selectedIndex];

        if (!option || !option.value) {
            unitLabel.textContent = '-';
            info.textContent = 'Pilih bahan untuk melihat stok dan harga terbarunya.';
            return;
        }

        const unit = option.dataset.unit || '-';
        const stock = Number(option.dataset.stock || 0);
        const price = option.dataset.price;

        unitLabel.textContent = unit;

        let priceText = 'Harga belum tersedia';

        if (price !== undefined && price !== '') {
            priceText = 'Rp' + Number(price).toLocaleString('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 4
            }) + ' per ' + unit;
        }

        info.textContent =
            'Stok tersedia: ' +
            stock.toLocaleString('id-ID') +
            ' ' + unit +
            ' · ' + priceText;
    }

    function prepareRow(row) {
        const select = row.querySelector('[data-ingredient-select]');
        const removeButton = row.querySelector('[data-remove-row]');

        select.addEventListener('change', function () {
            updateIngredientInfo(row);
        });

        removeButton.addEventListener('click', function () {
            row.remove();

            if (container.children.length === 0) {
                tambahBaris();
            }
        });

        updateIngredientInfo(row);
    }

    function tambahBaris() {
        const html = template.innerHTML.replaceAll('INDEX', String(nextIndex));

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();

        const row = wrapper.firstElementChild;

        container.appendChild(row);

        prepareRow(row);

        nextIndex++;
    }

    addButton.addEventListener('click', tambahBaris);

    container.querySelectorAll('[data-recipe-row]').forEach(prepareRow);
});
</script>
@endsection
