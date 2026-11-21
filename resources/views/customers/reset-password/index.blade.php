
@extends('layouts.app')

@section('title', 'Reset Password Pelanggan')

@section('content')

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#b06c70]">
            Pengelolaan Akun
        </p>

        <h1 class="font-serif text-3xl font-bold text-[#4a3035]">
            Reset Password Pelanggan
        </h1>

        <p class="mt-2 text-sm text-[#98797b]">
            Cari akun Pelanggan berdasarkan nama atau nomor HP untuk melakukan reset password.
        </p>
    </div>

    {{-- PESAN STATUS --}}
    @if (session('status'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- PASSWORD SEMENTARA --}}
    @if (session('temporary_password'))
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">

            <p class="font-semibold text-amber-900">
                Password Sementara Pelanggan
            </p>

            <p class="mt-2 text-sm text-amber-800">
                Nama: {{ session('temporary_customer_name') }}
            </p>

            <p class="text-sm text-amber-800">
                Nomor HP: {{ session('temporary_customer_phone') ?? '-' }}
            </p>

            <div class="mt-4 rounded-xl border border-amber-200 bg-white p-4">
                <p class="text-xs font-medium text-stone-500">
                    Password sementara
                </p>

                <p class="mt-2 break-all font-mono text-xl font-bold tracking-wider text-stone-800">
                    {{ session('temporary_password') }}
                </p>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-amber-800">
                Berikan password sementara ini kepada Pelanggan.
                Pelanggan wajib menggantinya saat login berikutnya.
            </p>

        </div>
    @endif

    {{-- PENCARIAN --}}
    <div class="rounded-2xl border border-[#ead7d8] bg-[#fff9f7] p-5 shadow-sm">

        <form
            action="{{ route('customers.password-reset.index') }}"
            method="GET"
            class="flex flex-col gap-3 sm:flex-row"
        >

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau nomor HP Pelanggan..."
                class="flex-1 rounded-xl border border-[#ead6d8] bg-white px-4 py-3 text-sm outline-none focus:border-[#ad626c] focus:ring-4 focus:ring-[#ad626c]/10"
            >

            <button
                type="submit"
                class="rounded-xl bg-[#754248] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#8b5058]"
            >
                Cari Pelanggan
            </button>

            @if ($search !== '')
                <a
                    href="{{ route('customers.password-reset.index') }}"
                    class="rounded-xl border border-[#ead6d8] px-5 py-3 text-center text-sm font-semibold text-[#79565b] hover:bg-[#f8ecea]"
                >
                    Reset
                </a>
            @endif

        </form>

    </div>

    {{-- DAFTAR PELANGGAN --}}
    <div class="overflow-hidden rounded-2xl border border-[#ead7d8] bg-[#fff9f7] shadow-sm">

        <div class="border-b border-[#f1e3e1] p-5">
            <h2 class="font-semibold text-[#4a3033]">
                Daftar Akun Pelanggan
            </h2>

            <p class="mt-1 text-sm text-[#98797b]">
                Total hasil: {{ $customers->total() }} Pelanggan
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#f9efed] text-xs font-bold uppercase tracking-wide text-[#79565b]">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Pelanggan</th>
                        <th class="px-5 py-4">Nomor HP</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f4e8e5]">

                    @forelse ($customers as $index => $customer)

                        <tr class="transition hover:bg-[#fffaf8]">

                            <td class="px-5 py-4 text-[#9a7b80]">
                                {{ $customers->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#4a3033]">
                                {{ $customer->name }}
                            </td>

                            <td class="px-5 py-4 text-[#94797b]">
                                {{ $customer->phone ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">

                                <form
                                    action="{{ route('customers.password-reset.store', $customer) }}"
                                    method="POST"
                                    onsubmit="return confirm('Reset password untuk {{ $customer->name }}? Password lama tidak dapat digunakan lagi.')"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="rounded-lg bg-[#f8e7e6] px-4 py-2 text-xs font-bold text-[#9c565e] transition hover:bg-[#eecbc5]"
                                    >
                                        Reset Password
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="px-5 py-14 text-center text-stone-500"
                            >
                                Belum ada akun Pelanggan yang terdaftar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-[#f1e3e1] px-5 py-4">
            {{ $customers->links() }}
        </div>

    </div>

</div>

@endsection
