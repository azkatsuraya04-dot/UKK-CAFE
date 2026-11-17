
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

    $nextIndex = max(array_keys($formItems)) + 1;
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
            Belum ada menu aktif yang memiliki resep.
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

                            <div>
                                <label for="table_number"
                                       class="mb-2 block text-sm font-medium text-stone-700">
                                    Nomor Meja
                                </label>

                                <select
                                    name="table_number"
                                    id="table_number"
                                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm">

                                    <option value="">Tanpa Nomor Meja</option>

                                    @foreach(range(1, 10) as $table)
                                        <option value="{{ $table }}"
                                            @selected(old('table_number') == $table)>
                                            Meja {{ $table }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('table_number')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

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

                                    <option value="tunai"
                                        @selected(old('payment_method', 'tunai') === 'tunai')>
                                        Tunai
                                    </option>

                                    <option value="qris"
                                        @selected(old('payment_method') === 'qris')>
                                        QRIS
                                    </option>
                                </select>

                                @error('payment_method')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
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
                                                        data-price="{{ $menu->selling_price }}"
                                                        data-sold-out="{{ $menu->is_sold_out ? '1' : '0' }}"
                                                        data-requirements="{{ json_encode($menu->stock_requirements) }}"
                                                        @disabled($menu->is_sold_out)
                                                        @selected((string) ($item['menu_id'] ?? '') === (string) $menu->id)>

                                                        {{ $menu->code }} - {{ $menu->name }}

                                                        @if($menu->is_sold_out)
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
                            data-price="{{ $menu->selling_price }}"
                            data-sold-out="{{ $menu->is_sold_out ? '1' : '0' }}"
                            data-requirements="{{ json_encode($menu->stock_requirements) }}"
                            @disabled($menu->is_sold_out)>

                            {{ $menu->code }} - {{ $menu->name }}

                            @if($menu->is_sold_out)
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

    if (!container || !template || !addButton || !warning || !submitButton || !form) {
        return;
    }

    let nextIndex = Number(container.dataset.nextIndex || 0);

    const formatNumber = (value) => {
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 3
        }).format(value);
    };

    const formatRupiah = (value) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    };

    function getSelectedMenu(row) {
        const select = row.querySelector('[data-menu-select]');
        const option = select.options[select.selectedIndex];

        if (!option || !option.value || option.dataset.soldOut === '1') {
            return null;
        }

        return option;
    }

    // Mencegah menu yang sama dipilih lebih dari satu baris.
    function syncMenuOptions() {
        const selects = container.querySelectorAll('[data-menu-select]');

        const selectedIds = [];

        selects.forEach(select => {
            if (select.value) {
                selectedIds.push(select.value);
            }
        });

        selects.forEach(select => {
            const currentId = select.value;

            Array.from(select.options).forEach(option => {
                if (!option.value) return;

                const isSoldOut = option.dataset.soldOut === '1';

                const isUsedElsewhere =
                    selectedIds.includes(option.value) &&
                    option.value !== currentId;

                option.disabled = isSoldOut || isUsedElsewhere;
            });
        });
    }

    // Menghitung kebutuhan gabungan seluruh bahan.
    function checkCombinedStock() {
        const requirementsMap = new Map();

        container.querySelectorAll('[data-order-row]').forEach(row => {
            const option = getSelectedMenu(row);

            if (!option) return;

            const quantity = Number(
                row.querySelector('[data-item-quantity]').value
            );

            if (!Number.isInteger(quantity) || quantity < 1) {
                return;
            }

            let requirements = [];

            try {
                requirements = JSON.parse(
                    option.dataset.requirements || '[]'
                );
            } catch (error) {
                console.error('Data kebutuhan bahan tidak valid.', error);
                return;
            }

            requirements.forEach(item => {
                const ingredientId = String(item.ingredient_id);

                const needed =
                    Number(item.quantity_per_portion) * quantity;

                if (!requirementsMap.has(ingredientId)) {
                    requirementsMap.set(ingredientId, {
                        name: item.name,
                        unit: item.unit,
                        needed: 0,
                        stock: Number(item.available_stock)
                    });
                }

                requirementsMap.get(ingredientId).needed += needed;
            });
        });

        const shortages = [];

        requirementsMap.forEach(item => {
            const needed = Math.round(item.needed * 1000) / 1000;
            const stock = Math.round(item.stock * 1000) / 1000;

            if (needed > stock) {
                shortages.push(
                    `${item.name}: kebutuhan ${formatNumber(needed)} ${item.unit}, ` +
                    `stok tersedia ${formatNumber(stock)} ${item.unit}, ` +
                    `kekurangan ${formatNumber(needed - stock)} ${item.unit}.`
                );
            }
        });

        const hasShortage = shortages.length > 0;

        if (hasShortage) {
            warning.textContent =
                'Stok bahan tidak mencukupi untuk seluruh keranjang:\n' +
                shortages.join('\n') +
                '\n\nKurangi jumlah pesanan atau pilih menu lain.';

            warning.classList.remove('hidden');
        } else {
            warning.textContent = '';
            warning.classList.add('hidden');
        }

        submitButton.disabled = hasShortage;

        return !hasShortage;
    }

    // Menghitung subtotal, biaya layanan, pajak, dan total.
    function updateSummary() {
        let subtotal = 0;

        container.querySelectorAll('[data-order-row]').forEach(row => {
            const option = getSelectedMenu(row);

            const quantity = Number(
                row.querySelector('[data-item-quantity]').value
            );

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

        const service = Math.round(subtotal * 0.05 * 100) / 100;
        const tax = Math.round((subtotal + service) * 0.10 * 100) / 100;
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

    function prepareRow(row) {
        const select = row.querySelector('[data-menu-select]');
        const quantity = row.querySelector('[data-item-quantity]');
        const removeButton = row.querySelector('[data-remove-item]');

        select.addEventListener('change', function () {
            syncMenuOptions();
            updateSummary();
        });

        quantity.addEventListener('input', updateSummary);

        removeButton.addEventListener('click', function () {
            row.remove();

            if (container.children.length === 0) {
                addOrderRow();
            }

            syncMenuOptions();
            updateSummary();
        });
    }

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

        syncMenuOptions();
        updateSummary();
    }

    addButton.addEventListener('click', addOrderRow);

    container.querySelectorAll('[data-order-row]').forEach(prepareRow);

    form.addEventListener('submit', function (event) {
        if (!checkCombinedStock()) {
            event.preventDefault();

            warning.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    syncMenuOptions();
    updateSummary();
});
</script>
@endsection
