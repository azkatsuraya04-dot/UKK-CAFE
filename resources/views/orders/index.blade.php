
@extends('layouts.app')

@section('title', 'Daftar Pesanan - Kedai Kopi Senja')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-amber-700">Pengelolaan Transaksi</p>
            <h1 class="text-2xl font-bold text-stone-800">Daftar Pesanan</h1>
            <p class="mt-1 text-sm text-stone-500">
                Pantau pesanan dan riwayat transaksi kedai.
            </p>
        </div>

        <a href="{{ route('orders.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-amber-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-900">
            + Transaksi Baru
        </a>
    </div>

    {{-- PENYARINGAN PESANAN --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5">
        <form action="{{ route('orders.index') }}" method="GET"
            class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="flex-1">
                <label for="status" class="mb-2 block text-sm font-medium text-stone-700">
                    Saring Pesanan
                </label>

                <select name="status" id="status"
                        class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm">

                    <option value="">Semua Pesanan</option>

                    <option value="antrian" @selected($status === 'antrian')>
                        Semua Antrean
                    </option>

                    <option value="baru" @selected($status === 'baru')>
                        Baru
                    </option>

                    <option value="diproses" @selected($status === 'diproses')>
                        Diproses
                    </option>

                    <option value="selesai" @selected($status === 'selesai')>
                        Selesai
                    </option>

                    <option value="dibatalkan" @selected($status === 'dibatalkan')>
                        Dibatalkan
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="rounded-xl bg-stone-800 px-5 py-3 text-sm font-semibold text-white hover:bg-stone-900">
                Terapkan
            </button>

            <a href="{{ route('orders.index') }}"
            class="rounded-xl border border-stone-300 px-5 py-3 text-center text-sm font-semibold text-stone-600 hover:bg-stone-50">
                Atur Ulang
            </a>

        </form>
    </div>

    {{-- PESAN --}}
    @if(session('status'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Total Pesanan</p>
            <p class="mt-2 text-2xl font-bold text-stone-800">
                {{ number_format($orders->total(), 0, ',', '.') }}
            </p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5">
            <p class="text-sm text-stone-500">Pesanan Baru pada Halaman Ini</p>
            <p class="mt-2 text-2xl font-bold text-amber-700">
                {{ $orders->getCollection()->where('status', 'baru')->count() }}
            </p>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

        <div class="border-b border-stone-100 px-5 py-4">
            <h2 class="font-semibold text-stone-800">Riwayat Pesanan</h2>
            <p class="mt-1 text-xs text-stone-500">
                Pilih pesanan untuk melihat rincian dan struk.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">

                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-4">Nomor Pesanan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Kasir</th>
                        <th class="px-5 py-4">Meja</th>
                        <th class="px-5 py-4">Jumlah Menu</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Struk</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($orders as $order)
                        <tr class="transition hover:bg-amber-50/40">

                            <td class="px-5 py-4 font-semibold text-stone-800">
                                #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $order->order_date->locale('id')->translatedFormat('d M Y, H:i') }}
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $order->table_number ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $order->order_details_count }} jenis menu
                            </td>

                            <td class="px-5 py-4 font-semibold text-stone-800">
                                Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($order->status === 'baru')
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                        Baru
                                    </span>
                                @elseif($order->status === 'diproses')
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">
                                        Diproses
                                    </span>
                                @elseif($order->status === 'selesai')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Selesai
                                    </span>
                                @elseif($order->status === 'dibatalkan')
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs text-stone-600">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('orders.show', $order) }}"
                                   class="inline-flex whitespace-nowrap rounded-lg border border-amber-300 px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-50">
                                    Lihat Struk
                                </a>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    @if($order->status === 'baru')
                                        <form action="{{ route('orders.status', $order) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="diproses">
                                            <input type="hidden" name="return_to" value="queue">

                                            <button type="submit"
                                                class="inline-flex whitespace-nowrap rounded-lg bg-amber-800 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-900">
                                                Mulai Proses
                                            </button>
                                        </form>

                                        <form action="{{ route('orders.cancel', $order) }}" method="POST"
                                              data-confirm-cancel
                                              data-order-number="#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}">
                                            @csrf
                                            <input type="hidden" name="return_to" value="queue">

                                            <button type="submit"
                                                class="inline-flex whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700">
                                                Batalkan Pesanan
                                            </button>
                                        </form>
                                    @elseif($order->status === 'diproses')
                                        <form action="{{ route('orders.status', $order) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="selesai">
                                            <input type="hidden" name="return_to" value="queue">

                                            <button type="submit"
                                                class="inline-flex whitespace-nowrap rounded-lg bg-green-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-800">
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-stone-400">-</span>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">
                                <p class="font-medium text-stone-600">
                                    Belum ada transaksi.
                                </p>
                                <p class="mt-1 text-xs text-stone-400">
                                    Buat transaksi baru untuk memulai pencatatan pesanan.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="border-t border-stone-100 px-5 py-4">
                {{ $orders->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
