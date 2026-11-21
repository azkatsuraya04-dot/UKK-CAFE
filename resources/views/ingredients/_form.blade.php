
@php
    $selectedUnit = old('base_unit', $ingredient->base_unit ?? 'g');

    $priceUpdatedAt = old(
        'price_updated_at',
        isset($ingredient) && $ingredient->price_updated_at
            ? $ingredient->price_updated_at->format('Y-m-d')
            : ''
    );
@endphp

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">

    {{-- NAMA BAHAN --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#69464a]">
            Nama Bahan <span class="text-red-500">*</span>
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $ingredient->name ?? '') }}"
            required
            maxlength="100"
            placeholder="Contoh: Susu UHT"
            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3 text-sm text-[#4a3033] outline-none transition focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
        >

        @error('name')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- KODE SUPPLIER --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#69464a]">
            Kode Supplier
        </label>

        <input
            type="text"
            name="supplier_code"
            value="{{ old('supplier_code', $ingredient->supplier_code ?? '') }}"
            maxlength="50"
            placeholder="Kode dari Supplier API"
            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3 text-sm text-[#4a3033] outline-none transition focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
        >

        @error('supplier_code')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- SATUAN --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#69464a]">
            Satuan Dasar <span class="text-red-500">*</span>
        </label>

        <select
            name="base_unit"
            required
            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3 text-sm text-[#4a3033] outline-none transition focus:border-[#ad626c]"
        >
            <option value="g" @selected($selectedUnit === 'g')>
                Gram (g)
            </option>

            <option value="ml" @selected($selectedUnit === 'ml')>
                Mililiter (ml)
            </option>

            <option value="pcs" @selected($selectedUnit === 'pcs')>
                Pieces (pcs)
            </option>
        </select>

        @error('base_unit')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- STOK MINIMUM --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#69464a]">
            Batas Stok Minimum <span class="text-red-500">*</span>
        </label>

        <input
            type="number"
            name="minimum_stock"
            value="{{ old('minimum_stock', $ingredient->minimum_stock ?? '0.000') }}"
            required
            min="0"
            step="0.001"
            placeholder="0"
            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3 text-sm text-[#4a3033] outline-none transition focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
        >

        @error('minimum_stock')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- HARGA --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#69464a]">
            Harga per Satuan Dasar
        </label>

        <input
            type="number"
            name="unit_price"
            value="{{ old('unit_price', $ingredient->unit_price ?? '') }}"
            min="0"
            step="0.0001"
            placeholder="Contoh: 125.5000"
            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3 text-sm text-[#4a3033] outline-none transition focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
        >

        @error('unit_price')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- TANGGAL HARGA --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#69464a]">
            Tanggal Harga Diperbarui
        </label>

        <input
            type="date"
            name="price_updated_at"
            value="{{ $priceUpdatedAt }}"
            class="w-full rounded-xl border border-[#ebd8d7] bg-[#fff9f7] px-4 py-3 text-sm text-[#4a3033] outline-none transition focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
        >

        @error('price_updated_at')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-6 rounded-xl border border-[#f1e3e1] bg-[#fff9f7] px-4 py-3">
    <p class="text-sm font-semibold text-[#795057]">
        Informasi Stok
    </p>
    <p class="mt-1 text-xs leading-6 text-[#98797b]">
        Stok bahan baru dimulai dari 0. Untuk menambahkan atau mengubah jumlah stok, gunakan fitur Stok Masuk agar riwayat persediaan tercatat.
    </p>
</div>

{{-- TOMBOL --}}
<div class="mt-8 flex flex-wrap gap-3">

    <button
        type="submit"
        class="rounded-xl bg-[#754248] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#8b5058]"
    >
        {{ $submitLabel }}
    </button>

    <a
        href="{{ route('ingredients.index') }}"
        class="rounded-xl border border-[#ebd8d7] px-6 py-3 text-sm font-semibold text-[#79565b] transition hover:bg-[#f8ecea]"
    >
        Batal
    </a>

</div>
