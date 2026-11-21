
@extends('layouts.app')

@section('title', 'Rincian Pesanan - Kedai Kopi Senja')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- NAVIGASI --}}
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <div>
            <a href="{{ route('orders.index') }}"
               class="text-sm font-medium text-amber-800 hover:text-amber-950">
                ← Kembali ke Daftar Pesanan
            </a>

            <h1 class="mt-2 text-2xl font-bold text-stone-800">
                Rincian Pesanan
            </h1>
        </div>

        <button type="button"
                onclick="window.print()"
                class="rounded-xl bg-amber-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-900">
            Cetak Struk
        </button>
    </div>

    @if(session('status'))

        {{-- PESAN KESALAHAN --}}
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 print:hidden">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- TINDAKAN PESANAN --}}
        @if($order->status === 'baru')
            <div class="rounded-2xl border border-stone-200 bg-white p-5 print:hidden">
                <h3 class="font-semibold text-stone-800">
                    Tindakan Pesanan
                </h3>

                <p class="mt-1 text-sm text-stone-500">
                    Pesanan masih baru dan belum mulai diproses.
                </p>

                <div class="mt-4 flex flex-wrap gap-3">

                    <form action="{{ route('orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="diproses">

                        <button type="submit"
                            class="rounded-xl bg-amber-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-900">
                            Mulai Proses
                        </button>
                    </form>

                    <form action="{{ route('orders.cancel', $order) }}"
                        method="POST"
                        data-confirm-cancel
                        data-order-number="#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}">

                        @csrf

                        <button type="submit"
                            class="rounded-xl border border-red-300 px-5 py-3 text-sm font-semibold text-red-600 hover:bg-red-50">
                            Batalkan Pesanan
                        </button>
                    </form>

                </div>
            </div>

        @elseif($order->status === 'diproses')
            <div class="rounded-2xl border border-stone-200 bg-white p-5 print:hidden">
                <h3 class="font-semibold text-stone-800">
                    Tindakan Pesanan
                </h3>

                <p class="mt-1 text-sm text-stone-500">
                    Pesanan sedang diproses dan tidak dapat dibatalkan.
                </p>

                <form action="{{ route('orders.status', $order) }}"
                    method="POST"
                    class="mt-4">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="selesai">

                    <button type="submit"
                        class="rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                        Tandai Selesai
                    </button>
                </form>
            </div>

        @elseif($order->status === 'selesai')
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800 print:hidden">
                Pesanan sudah selesai. Tidak ada tindakan lanjutan.
            </div>

        @elseif($order->status === 'dibatalkan')
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 print:hidden">
                Pesanan sudah dibatalkan dan stok bahan telah dikembalikan.
            </div>
        @endif
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 print:hidden">
            {{ session('status') }}
        </div>
    @endif

    {{-- STRUK --}}
    <div id="receipt"
         class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">

        {{-- IDENTITAS KAFE --}}
        <div class="border-b border-dashed border-stone-300 pb-6 text-center">
            <div class="text-3xl">&#9749;</div>

            <h2 class="mt-2 font-serif text-2xl font-bold text-stone-800">
                Kedai Kopi Senja
            </h2>

            <p class="mt-1 text-xs text-stone-500">
                Terima kasih telah berkunjung.
            </p>
        </div>

        {{-- INFORMASI PESANAN --}}
        <div class="grid grid-cols-2 gap-4 border-b border-dashed border-stone-300 py-5 text-sm">

            <div>
                <p class="text-xs text-stone-500">Nomor Pesanan</p>
                <p class="mt-1 font-bold text-stone-800">
                    #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                </p>
            </div>

            <div class="text-right">
                <p class="text-xs text-stone-500">Tanggal</p>
                <p class="mt-1 font-medium text-stone-800">
                    {{ $order->order_date->locale('id')->translatedFormat('d F Y, H:i') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-stone-500">Kasir</p>
                <p class="mt-1 font-medium text-stone-800">
                    {{ $order->user->name ?? '-' }}
                </p>
            </div>

            <div class="text-right">
                <p class="text-xs text-stone-500">Nomor Meja</p>
                <p class="mt-1 font-medium text-stone-800">
                    {{ $order->table_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-stone-500">Pembayaran</p>
                <p class="mt-1 font-medium uppercase text-stone-800">
                    {{ $order->payment_method }}
                </p>
            </div>

            <div class="text-right">
                <p class="text-xs text-stone-500">Status</p>
                <p class="mt-1 font-semibold text-amber-800">
                    {{ ucfirst($order->status) }}
                </p>
            </div>

        </div>

        {{-- DETAIL MENU --}}
        <div class="py-5">
            <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-stone-700">
                Rincian Pesanan
            </h3>

            <div class="space-y-4">

                @foreach($order->orderDetails as $detail)
                    <div class="flex justify-between gap-4 text-sm">

                        <div class="min-w-0">
                            <p class="font-semibold text-stone-800">
                                {{ $detail->menu->name ?? 'Menu tidak ditemukan' }}
                            </p>

                            <p class="mt-1 text-xs text-stone-500">
                                {{ $detail->quantity }} ×
                                Rp{{ number_format((float) $detail->unit_price_at_order, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="shrink-0 font-semibold text-stone-800">
                            Rp{{ number_format((float) $detail->subtotal_item, 0, ',', '.') }}
                        </p>

                    </div>
                @endforeach

            </div>
        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="space-y-3 border-t border-dashed border-stone-300 pt-5 text-sm">

            <div class="flex justify-between gap-3">
                <span class="text-stone-500">Subtotal</span>
                <span class="font-medium text-stone-800">
                    Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-3">
                <span class="text-stone-500">Biaya Layanan (5%)</span>
                <span class="font-medium text-stone-800">
                    Rp{{ number_format((float) $order->service_charge, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-3">
                <span class="text-stone-500">Pajak (10%)</span>
                <span class="font-medium text-stone-800">
                    Rp{{ number_format((float) $order->tax, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-3 border-t border-stone-200 pt-4">
                <span class="font-bold text-stone-800">
                    Total Pembayaran
                </span>

                <span class="text-xl font-bold text-amber-800">
                    Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                </span>
            </div>

        </div>

        {{-- PENUTUP --}}
        <div class="mt-7 border-t border-dashed border-stone-300 pt-5 text-center">
            <p class="font-serif text-base font-semibold text-stone-800">
                Terima kasih!
            </p>

            <p class="mt-1 text-xs text-stone-500">
                Selamat menikmati pesanan Anda.
            </p>
        </div>

    </div>

</div>

{{-- PENGATURAN CETAK --}}
<style>
@media print {
    body {
        background: white !important;
    }

    body * {
        visibility: hidden;
    }

    #receipt,
    #receipt * {
        visibility: visible;
    }

    #receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
        box-shadow: none;
        padding: 12px;
    }

    @page {
        margin: 10mm;
    }
}
</style>
@endsection
