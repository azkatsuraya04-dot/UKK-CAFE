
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
        <label class="mb-2 block text-sm font-semibold text-[#563a29]">
            Nama Bahan <span class="text-red-500">*</span>
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $ingredient->name ?? '') }}"
            required
            maxlength="100"
            placeholder="Contoh: Susu UHT"
            class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3 text-sm text-[#493125] outline-none transition focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
        >

        @error('name')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- KODE SUPPLIER --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#563a29]">
            Kode Supplier
        </label>

        <input
            type="text"
            name="supplier_code"
            value="{{ old('supplier_code', $ingredient->supplier_code ?? '') }}"
            maxlength="50"
            placeholder="Kode dari Supplier API"
            class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3 text-sm text-[#493125] outline-none transition focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
        >

        @error('supplier_code')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- SATUAN --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#563a29]">
            Satuan Dasar <span class="text-red-500">*</span>
        </label>

        <select
            name="base_unit"
            required
            class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3 text-sm text-[#493125] outline-none transition focus:border-[#bd762f]"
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
        <label class="mb-2 block text-sm font-semibold text-[#563a29]">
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
            class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3 text-sm text-[#493125] outline-none transition focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
        >

        @error('minimum_stock')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- HARGA --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#563a29]">
            Harga per Satuan Dasar
        </label>

        <input
            type="number"
            name="unit_price"
            value="{{ old('unit_price', $ingredient->unit_price ?? '') }}"
            min="0"
            step="0.0001"
            placeholder="Contoh: 125.5000"
            class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3 text-sm text-[#493125] outline-none transition focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
        >

        @error('unit_price')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- TANGGAL HARGA --}}
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#563a29]">
            Tanggal Harga Diperbarui
        </label>

        <input
            type="date"
            name="price_updated_at"
            value="{{ $priceUpdatedAt }}"
            class="w-full rounded-xl border border-[#e5d5c1] bg-[#fffdf9] px-4 py-3 text-sm text-[#493125] outline-none transition focus:border-[#bd762f] focus:ring-4 focus:ring-[#bd762f]/10"
        >

        @error('price_updated_at')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-6 rounded-xl border border-[#efdfc9] bg-[#fff8ed] px-4 py-3">
    <p class="text-sm font-semibold text-[#795332]">
        Informasi Stok
    </p>
    <p class="mt-1 text-xs leading-6 text-[#987d68]">
        Stok bahan baru dimulai dari 0. Untuk menambahkan atau mengubah jumlah stok, gunakan fitur Stok Masuk agar riwayat persediaan tercatat.
    </p>
</div>

{{-- TOMBOL --}}
<div class="mt-8 flex flex-wrap gap-3">

    <button
        type="submit"
        class="rounded-xl bg-[#60391f] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#7b4a28]"
    >
        {{ $submitLabel }}
    </button>

    <a
        href="{{ route('ingredients.index') }}"
        class="rounded-xl border border-[#e5d5c1] px-6 py-3 text-sm font-semibold text-[#77563e] transition hover:bg-[#f8f0e7]"
    >
        Batal
    </a>

</div>
