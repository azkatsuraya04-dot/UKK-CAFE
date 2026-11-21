
@extends('layouts.app')

@section('title', 'Transaksi Baru - Kedai Kopi Senja')

@section('content')
@php
    $formItems = old('items', [
        ['menu_id' => '', 'quantity' => 1]
    ]);

    if (empty($formItems)) {
        $formItems = [
            ['menu_id' => '', 'quantity' => 1]
        ];
    }

    $indices = array_map('intval', array_keys($formItems));
    $nextIndex = max($indices ?: [0]) + 1;
@endphp

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <a href="{{ route('orders.index') }}"
           class="text-sm font-medium text-amber-800 hover:text-amber-950">
            ← Kembali ke Daftar Pesanan
        </a>

        <h1 class="mt-3 text-2xl font-bold text-stone-800">
            Transaksi Baru
        </h1>

        <p class="mt-1 text-sm text-stone-500">
            Pilih menu dan masukkan jumlah pesanan pelanggan.
        </p>
    </div>

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Transaksi belum dapat disimpan:</p>

            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($menus->isEmpty())
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
            Belum ada menu yang terdaftar.
        </div>
    @else

        <form action="{{ route('orders.store') }}"
              method="POST"
              id="order-form">

            @csrf

            <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

                {{-- KERANJANG --}}
                <div class="space-y-5 xl:col-span-2">

                    {{-- INFORMASI PESANAN --}}
                    <div class="rounded-2xl border border-stone-200 bg-white p-5">

                        <h2 class="font-semibold text-stone-800">
                            Informasi Pesanan
                        </h2>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                            {{-- NOMOR MEJA --}}
                            <div>
                                <label for="table_number"
                                       class="mb-2 block text-sm font-medium text-stone-700">
                                    Nomor Meja
                                </label>

                                <select
                                    name="table_number"
                                    id="table_number"
                                    required
                                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm">

                                    <option value="" disabled @selected(old('table_number', '') === '')>
                                        Pilih nomor meja
                                    </option>

                                    @foreach(range(1, 10) as $table)
                                        <option value="{{ $table }}"
                                            @selected(old('table_number') == $table)>
                                            Meja {{ $table }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('table_number')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- METODE PEMBAYARAN --}}
                            <div>
                                <label for="payment_method"
                                       class="mb-2 block text-sm font-medium text-stone-700">
                                    Metode Pembayaran
                                </label>

                                <select
                                    name="payment_method"
                                    id="payment_method"
                                    required
                                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm">

                                    <option value="" disabled @selected(old('payment_method', '') === '')>
                                        Pilih metode pembayaran
                                    </option>

                                    <option value="tunai"
                                        @selected(old('payment_method') === 'tunai')>
                                        Tunai
                                    </option>

                                    <option value="qris"
                                        @selected(old('payment_method') === 'qris')>
                                        QRIS
                                    </option>

                                </select>

                                @error('payment_method')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- DAFTAR MENU --}}
                    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

                        <div class="flex flex-col gap-3 border-b border-stone-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <h2 class="font-semibold text-stone-800">
                                    Daftar Menu Pesanan
                                </h2>

                                <p class="mt-1 text-xs text-stone-500">
                                    Tambahkan beberapa menu dalam satu transaksi.
                                </p>
                            </div>

                            <button
                                type="button"
                                id="add-order-item"
                                class="rounded-xl bg-amber-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-900">
                                + Tambah Menu
                            </button>

                        </div>

                        {{-- BARIS MENU --}}
                        <div id="order-rows"
                             class="space-y-4 p-5"
                             data-next-index="{{ $nextIndex }}">

                            @foreach($formItems as $index => $item)

                                <div data-order-row
                                     class="rounded-xl border border-stone-200 bg-stone-50 p-4">

                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-stone-700">
                                            Menu Pesanan
                                        </p>

                                        <button
                                            type="button"
                                            data-remove-item
                                            class="text-xs font-semibold text-red-600 hover:text-red-800">
                                            Hapus
                                        </button>
                                    </div>

                                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        {{-- PILIH MENU --}}
                                        <div>
                                            <label class="mb-2 block text-sm font-medium text-stone-700">
                                                Pilih Menu
                                            </label>

                                            <select
                                                name="items[{{ $index }}][menu_id]"
                                                data-menu-select
                                                required
                                                class="w-full rounded-xl border border-stone-300 bg-white px-3 py-3 text-sm">

                                                <option value="">Pilih menu</option>

                                                @foreach($menus as $menu)
                                                    <option
                                                        value="{{ $menu->id }}"
                                                        data-label="{{ $menu->code }} - {{ $menu->name }}"
                                                        data-price="{{ $menu->selling_price }}"
                                                        data-active="{{ $menu->is_active ? '1' : '0' }}"
                                                        data-has-recipe="{{ $menu->has_valid_recipe ? '1' : '0' }}"
                                                        data-orderable="{{ $menu->is_orderable ? '1' : '0' }}"
                                                        data-sold-out="{{ $menu->is_sold_out ? '1' : '0' }}"
                                                        data-requirements="{{ json_encode($menu->stock_requirements) }}"
                                                        @disabled(!$menu->is_orderable)
                                                        @selected(
                                                            (string) ($item['menu_id'] ?? '') === (string) $menu->id
                                                            && $menu->is_orderable
                                                        )>

                                                        {{ $menu->code }} - {{ $menu->name }}

                                                        @if(!$menu->is_active)
                                                            (Tidak aktif)
                                                        @elseif(!$menu->has_valid_recipe)
                                                            (Tidak tersedia)
                                                        @elseif($menu->is_sold_out)
                                                            (Habis)
                                                        @endif

                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>

                                        {{-- JUMLAH PORSI --}}
                                        <div>
                                            <label class="mb-2 block text-sm font-medium text-stone-700">
                                                Jumlah Porsi
                                            </label>

                                            <input
                                                type="number"
                                                name="items[{{ $index }}][quantity]"
                                                data-item-quantity
                                                value="{{ $item['quantity'] ?? 1 }}"
                                                min="1"
                                                max="999"
                                                step="1"
                                                required
                                                class="w-full rounded-xl border border-stone-300 bg-white px-3 py-3 text-sm">
                                        </div>

                                    </div>

                                    {{-- SUBTOTAL MENU --}}
                                    <div data-item-subtotal
                                         class="mt-3 rounded-lg bg-white px-3 py-3 text-xs text-stone-600">
                                        Pilih menu untuk menghitung subtotal.
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        {{-- PERINGATAN STOK --}}
                        <div
                            id="stock-warning"
                            role="alert"
                            class="hidden whitespace-pre-line border-t border-red-200 bg-red-50 p-4 text-sm leading-relaxed text-red-700">
                        </div>

                        <div class="border-t border-stone-100 bg-amber-50/50 px-5 py-4">
                            <p class="text-xs leading-relaxed text-amber-900">
                                Sistem akan memeriksa total kebutuhan bahan dari
                                seluruh menu sebelum pesanan disimpan.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- RINGKASAN PEMBAYARAN --}}
                <div class="space-y-5 xl:sticky xl:top-24">

                    <div class="rounded-2xl border border-stone-200 bg-white p-5">

                        <h2 class="font-semibold text-stone-800">
                            Ringkasan Pembayaran
                        </h2>

                        <div class="mt-5 space-y-4 text-sm">

                            <div class="flex justify-between gap-3">
                                <span class="text-stone-500">Subtotal</span>

                                <span id="summary-subtotal" class="font-semibold">
                                    Rp0
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-stone-500">Biaya Layanan (5%)</span>

                                <span id="summary-service" class="font-semibold">
                                    Rp0
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-stone-500">Pajak (10%)</span>

                                <span id="summary-tax" class="font-semibold">
                                    Rp0
                                </span>
                            </div>

                            <div class="border-t border-dashed border-stone-300 pt-4">
                                <div class="flex justify-between gap-3">
                                    <span class="font-semibold text-stone-800">
                                        Total Pembayaran
                                    </span>

                                    <span id="summary-total"
                                          class="text-xl font-bold text-amber-800">
                                        Rp0
                                    </span>
                                </div>
                            </div>

                        </div>

                        <p class="mt-5 rounded-xl bg-stone-50 p-3 text-xs leading-relaxed text-stone-500">
                            Biaya layanan 5% dihitung dari subtotal.
                            Pajak 10% dihitung dari subtotal ditambah biaya layanan.
                        </p>

                        <button
                            type="submit"
                            id="submit-order"
                            disabled
                            class="mt-5 w-full rounded-xl bg-amber-800 px-5 py-3.5 text-sm font-semibold text-white hover:bg-amber-900 disabled:cursor-not-allowed disabled:bg-stone-400">
                            Buat Pesanan
                        </button>

                        <a href="{{ route('orders.index') }}"
                           class="mt-3 block w-full rounded-xl border border-stone-300 px-5 py-3 text-center text-sm font-semibold text-stone-600 hover:bg-stone-50">
                            Batal
                        </a>

                    </div>
                </div>

            </div>
        </form>

    @endif

</div>

{{-- TEMPLATE MENU TAMBAHAN --}}
<template id="order-row-template">

    <div data-order-row
         class="rounded-xl border border-stone-200 bg-stone-50 p-4">

        <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-stone-700">
                Menu Pesanan
            </p>

            <button
                type="button"
                data-remove-item
                class="text-xs font-semibold text-red-600 hover:text-red-800">
                Hapus
            </button>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Pilih Menu
                </label>

                <select
                    name="items[INDEX][menu_id]"
                    data-menu-select
                    required
                    class="w-full rounded-xl border border-stone-300 bg-white px-3 py-3 text-sm">

                    <option value="">Pilih menu</option>

                    @foreach($menus as $menu)
                        <option
                            value="{{ $menu->id }}"
                            data-label="{{ $menu->code }} - {{ $menu->name }}"
                            data-price="{{ $menu->selling_price }}"
                            data-active="{{ $menu->is_active ? '1' : '0' }}"
                            data-has-recipe="{{ $menu->has_valid_recipe ? '1' : '0' }}"
                            data-orderable="{{ $menu->is_orderable ? '1' : '0' }}"
                            data-sold-out="{{ $menu->is_sold_out ? '1' : '0' }}"
                            data-requirements="{{ json_encode($menu->stock_requirements) }}"
                            @disabled(!$menu->is_orderable)>

                            {{ $menu->code }} - {{ $menu->name }}

                            @if(!$menu->is_active)
                                (Tidak aktif)
                            @elseif(!$menu->has_valid_recipe)
                                (Tidak tersedia)
                            @elseif($menu->is_sold_out)
                                (Habis)
                            @endif

                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Jumlah Porsi
                </label>

                <input
                    type="number"
                    name="items[INDEX][quantity]"
                    data-item-quantity
                    value="1"
                    min="1"
                    max="999"
                    step="1"
                    required
                    class="w-full rounded-xl border border-stone-300 bg-white px-3 py-3 text-sm">
            </div>

        </div>

        <div data-item-subtotal
             class="mt-3 rounded-lg bg-white px-3 py-3 text-xs text-stone-600">
            Pilih menu untuk menghitung subtotal.
        </div>

    </div>

</template>

{{-- PERHITUNGAN KERANJANG DAN STOK GABUNGAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('order-rows');
    const template = document.getElementById('order-row-template');
    const addButton = document.getElementById('add-order-item');
    const warning = document.getElementById('stock-warning');
    const submitButton = document.getElementById('submit-order');
    const form = document.getElementById('order-form');

    if (
        !container ||
        !template ||
        !addButton ||
        !warning ||
        !submitButton ||
        !form
    ) {
        return;
    }

    let nextIndex = Number(container.dataset.nextIndex || 0);

    const EPSILON = 0.000001;

    // Format angka bahan.
    const formatNumber = (value) => {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 3
        }).format(value);
    };

    // Format rupiah.
    const formatRupiah = (value) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    };

    // Mengambil menu terpilih pada suatu baris.
    function getSelectedMenu(row) {
        const select = row.querySelector('[data-menu-select]');
        const option = select.options[select.selectedIndex];

        if (!option || !option.value) {
            return null;
        }

        return option;
    }

    // Mengambil kebutuhan bahan menu.
    function getMenuRequirements(option) {
        try {
            const requirements = JSON.parse(
                option.dataset.requirements || '[]'
            );

            return Array.isArray(requirements) ? requirements : [];

        } catch (error) {
            console.error('Data kebutuhan bahan tidak valid.', error);
            return [];
        }
    }

    // Memeriksa jumlah porsi.
    function getRowQuantity(row) {
        const input = row.querySelector('[data-item-quantity]');
        const quantity = Number(input.value);

        if (
            !Number.isInteger(quantity) ||
            quantity < 1 ||
            quantity > 999
        ) {
            return 0;
        }

        return quantity;
    }

    // Menghitung kebutuhan bahan dari baris lain.
    function getReservedRequirements(excludedRow = null) {
        const requirementsMap = new Map();

        container.querySelectorAll('[data-order-row]').forEach(row => {

            if (row === excludedRow) {
                return;
            }

            const option = getSelectedMenu(row);
            const quantity = getRowQuantity(row);

            if (!option || quantity < 1) {
                return;
            }

            if (option.dataset.orderable !== '1') {
                return;
            }

            getMenuRequirements(option).forEach(item => {

                const ingredientId = String(item.ingredient_id);

                const needed =
                    Number(item.quantity_per_portion) * quantity;

                const stock = Number(item.available_stock);

                if (!requirementsMap.has(ingredientId)) {
                    requirementsMap.set(ingredientId, {
                        name: item.name,
                        unit: item.unit,
                        stock: stock,
                        needed: 0
                    });
                }

                const current = requirementsMap.get(ingredientId);

                current.stock = Math.min(current.stock, stock);
                current.needed += needed;
            });
        });

        return requirementsMap;
    }

    // Mengecek apakah menu bisa ditambahkan dengan sisa stok.
    function canSelectMenu(option, quantity, reservedMap) {

        if (
            option.dataset.orderable !== '1' ||
            !Number.isInteger(quantity) ||
            quantity < 1
        ) {
            return false;
        }

        const requirements = getMenuRequirements(option);

        if (requirements.length === 0) {
            return false;
        }

        for (const item of requirements) {

            const ingredientId = String(item.ingredient_id);

            const reserved = reservedMap.get(ingredientId);

            const availableStock = reserved
                ? reserved.stock
                : Number(item.available_stock);

            const alreadyNeeded = reserved
                ? reserved.needed
                : 0;

            const additionalNeeded =
                Number(item.quantity_per_portion) * quantity;

            if (
                !Number.isFinite(availableStock) ||
                !Number.isFinite(additionalNeeded) ||
                alreadyNeeded + additionalNeeded > availableStock + EPSILON
            ) {
                return false;
            }
        }

        return true;
    }

    // Sinkronisasi pilihan menu pada semua dropdown.
    function syncMenuOptions() {

        const rows = Array.from(
            container.querySelectorAll('[data-order-row]')
        );

        rows.forEach(row => {

            const select = row.querySelector('[data-menu-select]');
            const quantity = getRowQuantity(row) || 1;
            const currentId = select.value;

            // Kebutuhan bahan dari baris lain.
            const reservedMap = getReservedRequirements(row);

            rows.forEach(otherRow => {

                const otherSelect =
                    otherRow.querySelector('[data-menu-select]');

                const selectedId = otherSelect.value;

                if (otherRow === row || !selectedId) {
                    return;
                }

            });

            Array.from(select.options).forEach(option => {

                if (!option.value) {
                    option.disabled = false;
                    return;
                }

                const isActive = option.dataset.active === '1';
                const hasRecipe = option.dataset.hasRecipe === '1';
                const isSoldOut = option.dataset.soldOut === '1';

                const isUsedElsewhere = rows.some(otherRow => {

                    if (otherRow === row) {
                        return false;
                    }

                    const otherSelect =
                        otherRow.querySelector('[data-menu-select]');

                    return otherSelect.value === option.value;
                });

                const isAvailable = canSelectMenu(
                    option,
                    quantity,
                    reservedMap
                );

                option.disabled =
                    option.dataset.orderable !== '1' ||
                    isUsedElsewhere ||
                    !isAvailable;

                const baseLabel =
                    option.dataset.label ||
                    option.textContent.trim();

                if (!isActive) {
                    option.textContent = baseLabel + ' (Tidak aktif)';
                } else if (!hasRecipe) {
                    option.textContent = baseLabel + ' (Tidak tersedia)';
                } else if (isSoldOut) {
                    option.textContent = baseLabel + ' (Habis)';
                } else if (isUsedElsewhere) {
                    option.textContent = baseLabel + ' (Sudah dipilih)';
                } else if (!isAvailable) {
                    option.textContent =
                        baseLabel + ' (Stok keranjang tidak cukup)';
                } else {
                    option.textContent = baseLabel;
                }

            });

        });
    }

    // Memeriksa kebutuhan gabungan semua baris.
    function checkCombinedStock() {

        const requirementsMap = new Map();
        const shortages = [];
        let invalidRows = false;

        container.querySelectorAll('[data-order-row]').forEach(row => {

            const option = getSelectedMenu(row);
            const quantity = getRowQuantity(row);

            if (!option) {
                invalidRows = true;
                return;
            }

            if (quantity < 1) {
                invalidRows = true;
                return;
            }

            if (option.dataset.orderable !== '1') {
                invalidRows = true;
                return;
            }

            getMenuRequirements(option).forEach(item => {

                const ingredientId = String(item.ingredient_id);

                const needed =
                    Number(item.quantity_per_portion) * quantity;

                const stock = Number(item.available_stock);

                if (!requirementsMap.has(ingredientId)) {
                    requirementsMap.set(ingredientId, {
                        name: item.name,
                        unit: item.unit,
                        needed: 0,
                        stock: stock
                    });
                }

                const current = requirementsMap.get(ingredientId);

                current.needed += needed;
                current.stock = Math.min(current.stock, stock);

            });

        });

        requirementsMap.forEach(item => {

            const needed = Math.round(item.needed * 1000) / 1000;
            const stock = Math.round(item.stock * 1000) / 1000;

            if (needed > stock + EPSILON) {

                shortages.push(
                    `${item.name}: kebutuhan ${formatNumber(needed)} ${item.unit}, ` +
                    `stok tersedia ${formatNumber(stock)} ${item.unit}, ` +
                    `kekurangan ${formatNumber(needed - stock)} ${item.unit}.`
                );

            }

        });

        if (invalidRows) {
            shortages.unshift(
                'Pilih menu yang tersedia dan isi jumlah porsi dengan benar pada setiap baris.'
            );
        }

        const hasShortage = shortages.length > 0;

        if (hasShortage) {

            warning.textContent =
                'Stok atau pilihan menu belum memenuhi kebutuhan:\n' +
                shortages.join('\n') +
                '\n\nKurangi jumlah pesanan, hapus menu, atau pilih menu lain.';

            warning.classList.remove('hidden');

        } else {

            warning.textContent = '';
            warning.classList.add('hidden');

        }

        submitButton.disabled = hasShortage;

        return !hasShortage;
    }

    // Menghitung subtotal dan ringkasan pembayaran.
    function updateSummary() {

        // Perbarui status dropdown terlebih dahulu.
        syncMenuOptions();

        let subtotal = 0;

        container.querySelectorAll('[data-order-row]').forEach(row => {

            const option = getSelectedMenu(row);
            const quantity = getRowQuantity(row);

            const lineSubtotal = option && quantity > 0
                ? Number(option.dataset.price) * quantity
                : 0;

            subtotal += lineSubtotal;

            const lineLabel = row.querySelector('[data-item-subtotal]');

            if (lineLabel) {

                lineLabel.textContent = lineSubtotal > 0
                    ? 'Subtotal menu: ' + formatRupiah(lineSubtotal)
                    : 'Pilih menu untuk menghitung subtotal.';

            }

        });

        subtotal = Math.round(subtotal * 100) / 100;

        const service =
            Math.round(subtotal * 0.05 * 100) / 100;

        const tax =
            Math.round((subtotal + service) * 0.10 * 100) / 100;

        const total = subtotal + service + tax;

        document.getElementById('summary-subtotal').textContent =
            formatRupiah(subtotal);

        document.getElementById('summary-service').textContent =
            formatRupiah(service);

        document.getElementById('summary-tax').textContent =
            formatRupiah(tax);

        document.getElementById('summary-total').textContent =
            formatRupiah(total);

        checkCombinedStock();
    }

    // Menyiapkan event setiap baris.
    function prepareRow(row) {

        const select = row.querySelector('[data-menu-select]');
        const quantity = row.querySelector('[data-item-quantity]');
        const removeButton = row.querySelector('[data-remove-item]');

        select.addEventListener('change', updateSummary);

        quantity.addEventListener('input', updateSummary);

        removeButton.addEventListener('click', function () {

            row.remove();

            if (container.querySelectorAll('[data-order-row]').length === 0) {
                addOrderRow();
                return;
            }

            updateSummary();

        });

    }

    // Menambahkan baris menu.
    function addOrderRow() {

        const html = template.innerHTML.replaceAll(
            'INDEX',
            String(nextIndex)
        );

        const wrapper = document.createElement('div');

        wrapper.innerHTML = html.trim();

        const row = wrapper.firstElementChild;

        container.appendChild(row);

        prepareRow(row);

        nextIndex++;

        updateSummary();
    }

    // Tombol tambah menu.
    addButton.addEventListener('click', addOrderRow);

    // Pasang event pada baris awal.
    container.querySelectorAll('[data-order-row]').forEach(prepareRow);

    // Pemeriksaan terakhir sebelum submit.
    form.addEventListener('submit', function (event) {

        if (!checkCombinedStock()) {

            event.preventDefault();

            warning.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        }

    });

    // Hitung kondisi awal halaman.
    updateSummary();

});
</script>

@endsection
