@extends('layouts.app')

@section('title', 'Dashboard Kasir - Kedai Kopi Senja')

@section('content')
<div class="space-y-7">

    {{-- JUDUL --}}
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-amber-700">
            Dashboard
        </p>

        <h1 class="font-serif text-3xl font-bold text-[#4a3035]">
            Selamat Datang, Kasir!
        </h1>

        <p class="mt-2 text-sm text-stone-500">
            Selamat bekerja dan semoga harimu menyenangkan.
        </p>
    </div>

    {{-- SAMBUTAN --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#754248] to-[#af777b] p-7 text-white shadow-lg">

        <p class="text-sm text-amber-100">
            Kedai Kopi Senja
        </p>

        <h2 class="mt-3 font-serif text-2xl font-bold">
            Siap melayani pelanggan hari ini?
        </h2>

        <p class="mt-2 max-w-xl text-sm leading-6 text-[#f1dcda]">
            Buat pesanan, pantau antrean, dan kelola transaksi pelanggan.
        </p>

        <a href="{{ route('orders.create') }}"
           class="mt-5 inline-flex rounded-lg bg-white px-5 py-3 text-sm font-bold text-[#754248] transition hover:bg-amber-50">
            + Buat Transaksi Baru
        </a>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm">
            <p class="text-sm text-stone-500">Pesanan Hari Ini</p>
            <p class="mt-2 text-3xl font-bold text-stone-800">
                {{ $todayOrders }}
            </p>
        </div>

        <a href="{{ route('orders.index', ['status' => 'antrian']) }}"
           class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <p class="text-sm text-stone-500">Pesanan dalam Antrean</p>

            <p class="mt-2 text-3xl font-bold text-amber-700">
                {{ $waitingOrders }}
            </p>

            <p class="mt-3 text-xs font-semibold text-amber-800">
                Lihat antrean →
            </p>
        </a>

        <div class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm">
            <p class="text-sm text-stone-500">Pesanan Selesai Hari Ini</p>
            <p class="mt-2 text-3xl font-bold text-green-700">
                {{ $completedOrdersToday }}
            </p>
        </div>

        <div class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm">
            <p class="text-sm text-stone-500">Total Penjualan Hari Ini</p>
            <p class="mt-2 text-2xl font-bold text-stone-800">
                Rp{{ number_format((float) $todaySales, 0, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- AKSES CEPAT --}}
    <div>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-stone-800">
                Menu Kasir
            </h2>

            <p class="mt-1 text-sm text-stone-500">
                Pilih kegiatan yang ingin dilakukan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

            <a href="{{ route('orders.create') }}"
               class="group rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-6 shadow-sm transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-md">

                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#f8e7e6] text-xl text-[#9c565e]">
                    +
                </div>

                <h3 class="font-bold text-[#4a3033]">
                    Transaksi Baru
                </h3>

                <p class="mt-2 text-sm leading-6 text-[#98797b]">
                    Masukkan pesanan pelanggan dan buat transaksi baru.
                </p>

                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Buat Pesanan →
                </p>
            </a>

            <a href="{{ route('orders.index', ['status' => 'antrian']) }}"
               class="group rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-6 shadow-sm transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-md">

                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#f8e7e6] text-xl text-[#9c565e]">
                    <svg class="cafe-line-icon h-6 w-6" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                        <path d="M7 4v4M17 10v4M10 16v4"/>
                    </svg>
                </div>

                <h3 class="font-bold text-[#4a3033]">
                    Antrian Pesanan
                </h3>

                <p class="mt-2 text-sm leading-6 text-[#98797b]">
                    Pantau pesanan baru dan pesanan yang sedang diproses.
                </p>

                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Lihat Antrian →
                </p>
            </a>

            <a href="{{ route('orders.index') }}"
               class="group rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-6 shadow-sm transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-md">

                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#f8e7e6] text-xl text-[#9c565e]">
                    ◷
                </div>

                <h3 class="font-bold text-[#4a3033]">
                    Riwayat Transaksi
                </h3>

                <p class="mt-2 text-sm leading-6 text-[#98797b]">
                    Lihat seluruh transaksi dan buka kembali struk pesanan.
                </p>

                <p class="mt-4 text-sm font-semibold text-amber-800">
                    Lihat Riwayat →
                </p>
            </a>

        </div>
    </div>

</div>
@endsection