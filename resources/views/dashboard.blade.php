
@extends('layouts.app')

@section('title', 'Dashboard Kasir - Kedai Kopi Senja')

@section('content')

<div class="space-y-7">

    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#b27643]">
            Dashboard
        </p>

        <h2 class="font-serif text-3xl font-bold text-[#432719]">
            Selamat Datang, Kasir!
        </h2>

        <p class="mt-2 text-sm text-[#987d68]">
            Selamat bekerja dan semoga harimu menyenangkan.
        </p>
    </div>

    <div class="rounded-2xl bg-gradient-to-r from-[#60391f] to-[#95613b] p-7 text-white shadow-lg">
        <p class="text-sm text-[#f3ddc2]">
            Kedai Kopi Senja
        </p>

        <h3 class="mt-3 font-serif text-2xl font-bold">
            Siap melayani pelanggan hari ini?
        </h3>

        <p class="mt-2 max-w-xl text-sm leading-6 text-[#f1dfcd]">
            Kelola pesanan, pantau antrean, dan bantu pelanggan mendapatkan pengalaman terbaik.
        </p>

        <div class="mt-5 inline-flex rounded-lg bg-white/10 px-4 py-2 text-xs font-semibold">
            Modul transaksi sedang dikembangkan
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-2xl border border-[#eadcc9] bg-[#fffdf9] p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#f9ead6] text-xl text-[#a96113]">
                ＋
            </div>

            <h3 class="font-bold text-[#493125]">
                Transaksi Baru
            </h3>

            <p class="mt-2 text-sm leading-6 text-[#987d68]">
                Fitur pembuatan pesanan akan tersedia di sini.
            </p>
        </div>

        <div class="rounded-2xl border border-[#eadcc9] bg-[#fffdf9] p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#f9ead6] text-xl text-[#a96113]">
                ▤
            </div>

            <h3 class="font-bold text-[#493125]">
                Antrian Pesanan
            </h3>

            <p class="mt-2 text-sm leading-6 text-[#987d68]">
                Pantau status pesanan yang sedang berlangsung.
            </p>
        </div>

        <div class="rounded-2xl border border-[#eadcc9] bg-[#fffdf9] p-6 shadow-sm">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#f9ead6] text-xl text-[#a96113]">
                ◷
            </div>

            <h3 class="font-bold text-[#493125]">
                Riwayat Transaksi
            </h3>

            <p class="mt-2 text-sm leading-6 text-[#987d68]">
                Lihat transaksi yang pernah diproses.
            </p>
        </div>

    </div>

</div>

@endsection
