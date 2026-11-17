
@extends('layouts.app')

@section('title', 'Catat Stok Masuk - Kedai Kopi Senja')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- JUDUL --}}
    <div>
        <a href="{{ route('stock-entries.index') }}"
           class="text-sm font-medium text-amber-800 transition hover:text-amber-950">
            ← Kembali ke Riwayat Stok
        </a>

        <h1 class="mt-3 text-2xl font-bold text-stone-800">
            Catat Stok Masuk
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Masukkan informasi pembelian bahan baku.
        </p>
    </div>

    {{-- FORMULIR --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">

        @if($ingredients->isEmpty())

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Belum ada bahan baku yang tersedia. Tambahkan bahan terlebih dahulu melalui menu Bahan.

                <a href="{{ route('ingredients.create') }}"
                   class="mt-3 inline-block font-semibold underline">
                    Tambah Bahan
                </a>
            </div>

        @else

            <form action="{{ route('stock-entries.store') }}" method="POST">
                @csrf

                <div class="space-y-5">

                    {{-- TANGGAL --}}
                    <div>
                        <label for="entry_date"
                               class="mb-2 block text-sm font-medium text-stone-700">
                            Tanggal Pembelian
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="date"
                            id="entry_date"
                            name="entry_date"
                            value="{{ old('entry_date', now()->toDateString()) }}"
                            required
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none transition focus:border-amber-700 focus:ring-2 focus:ring-amber-100">

                        @error('entry_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- PILIH BAHAN --}}
                    <div>
                        <label for="ingredient_id"
                               class="mb-2 block text-sm font-medium text-stone-700">
                            Bahan Baku
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="ingredient_id"
                            name="ingredient_id"
                            required
                            class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-amber-700 focus:ring-2 focus:ring-amber-100">

                            <option value="">Pilih bahan baku</option>

                            @foreach($ingredients as $ingredient)
                                <option
                                    value="{{ $ingredient->id }}"
                                    data-unit="{{ $ingredient->base_unit }}"
                                    data-stock="{{ $ingredient->current_stock }}"
                                    @selected(old('ingredient_id') == $ingredient->id)>

                                    {{ $ingredient->name }}
                                    ({{ $ingredient->supplier_code ?? 'Tanpa kode' }})
                                </option>
                            @endforeach

                        </select>

                        @error('ingredient_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- INFORMASI STOK --}}
                    <div id="ingredient-info"
                         class="hidden rounded-xl border border-amber-200 bg-amber-50 p-4">

                        <p class="text-xs font-medium text-amber-800">
                            Informasi Persediaan Saat Ini
                        </p>

                        <p class="mt-1 text-lg font-bold text-amber-950"
                           id="current-stock">
                            -
                        </p>

                        <p class="mt-1 text-xs text-amber-800"
                           id="unit-information">
                            -
                        </p>

                    </div>

                    {{-- JUMLAH --}}
                    <div>
                        <label for="quantity"
                               class="mb-2 block text-sm font-medium text-stone-700">
                            Jumlah Pembelian
                            <span class="text-red-500">*</span>
                        </label>

                        <div class="flex overflow-hidden rounded-xl border border-stone-300 bg-white focus-within:border-amber-700 focus-within:ring-2 focus-within:ring-amber-100">

                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity') }}"
                                min="0.001"
                                max="99999999999.999"
                                step="0.001"
                                placeholder="Contoh: 1000"
                                required
                                class="w-full min-w-0 border-0 px-4 py-3 text-sm outline-none focus:ring-0">

                            <span id="quantity-unit"
                                  class="flex min-w-16 items-center justify-center bg-stone-100 px-4 text-sm text-stone-600">
                                -
                            </span>

                        </div>

                        @error('quantity')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-stone-500">
                            Masukkan jumlah sesuai satuan dasar bahan: g, ml, atau pcs.
                        </p>
                    </div>

                </div>

                {{-- INFORMASI --}}
                <div class="mt-6 rounded-xl bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-900">
                        Informasi Pencatatan
                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-amber-800">
                        Setelah disimpan, sistem akan menambahkan jumlah pembelian
                        ke stok bahan dan menyimpan riwayat tanggal serta pengguna
                        yang mencatatnya.
                    </p>
                </div>

                {{-- TOMBOL --}}
                <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-5">

                    <a href="{{ route('stock-entries.index') }}"
                       class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-600 transition hover:bg-stone-50">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-amber-800 px-6 py-3 text-sm font-semibold text-white transition hover:bg-amber-900">
                        Simpan Stok Masuk
                    </button>

                </div>

            </form>

        @endif

    </div>

</div>

{{-- MENAMPILKAN SATUAN DAN STOK BAHAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ingredientSelect = document.getElementById('ingredient_id');
    const quantityUnit = document.getElementById('quantity-unit');
    const ingredientInfo = document.getElementById('ingredient-info');
    const currentStock = document.getElementById('current-stock');
    const unitInformation = document.getElementById('unit-information');

    if (!ingredientSelect) {
        return;
    }

    function updateIngredientInfo() {
        const option = ingredientSelect.options[ingredientSelect.selectedIndex];

        if (!option || !option.value) {
            quantityUnit.textContent = '-';
            ingredientInfo.classList.add('hidden');
            return;
        }

        const unit = option.dataset.unit;
        const stock = Number(option.dataset.stock || 0);

        quantityUnit.textContent = unit;

        currentStock.textContent =
            stock.toLocaleString('id-ID', {
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + ' ' + unit;

        unitInformation.textContent =
            'Satuan dasar bahan: ' + unit;

        ingredientInfo.classList.remove('hidden');
    }

    ingredientSelect.addEventListener('change', updateIngredientInfo);

    updateIngredientInfo();
});
</script>
@endsection
