@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Judul halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm text-amber-700 font-medium">Pengelolaan Kafe</p>
            <h1 class="text-2xl font-bold text-stone-800">Data Menu</h1>
            <p class="text-sm text-stone-500 mt-1">
                Kelola daftar makanan dan minuman Kedai Kopi Senja.
            </p>
        </div>

        <a href="{{ route('menus.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-amber-800 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-900 transition">
            + Tambah Menu
        </a>
    </div>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan gagal --}}
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5">
        <p class="text-sm text-stone-500">Jumlah menu terdaftar</p>
        <p class="mt-1 text-3xl font-bold text-stone-800">
            {{ $menus->total() }}
            <span class="text-sm font-normal text-stone-500">menu</span>
        </p>
    </div>

    {{-- Pencarian dan penyaringan --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-5">
        <form action="{{ route('menus.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Cari Menu
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode atau nama menu..."
                    class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700 focus:ring-2 focus:ring-amber-100"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Kategori
                </label>

                <select name="category_id"
                        class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700">
                    <option value="">Semua Kategori</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-stone-700">
                    Status
                </label>

                <select name="status"
                        class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>
                        Aktif
                    </option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="md:col-span-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="rounded-xl bg-stone-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-stone-900">
                    Terapkan
                </button>

                <a href="{{ route('menus.index') }}"
                   class="rounded-xl border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50">
                    Atur Ulang
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel menu --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white">

        <div class="border-b border-stone-100 px-5 py-4">
            <h2 class="font-semibold text-stone-800">Daftar Menu</h2>
            <p class="mt-1 text-xs text-stone-500">
                Informasi menu yang tersedia di sistem.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Menu</th>
                        <th class="px-5 py-4">Nama Menu</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Harga Jual</th>
                        <th class="px-5 py-4">Resep</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">
                    @forelse($menus as $index => $menu)
                        <tr class="hover:bg-amber-50/40 transition">
                            <td class="px-5 py-4 text-stone-500">
                                {{ $menus->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-700">
                                {{ $menu->code }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-stone-800">
                                {{ $menu->name }}
                            </td>

                            <td class="px-5 py-4 text-stone-600">
                                {{ $menu->category->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-medium text-stone-800">
                                Rp{{ number_format($menu->selling_price, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($menu->recipe_count === 0)
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                        Belum dibuat
                                    </span>
                                @elseif(! $menu->recipe?->is_complete)
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Tidak tersedia
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Tersedia
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($menu->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-stone-200 px-3 py-1 text-xs font-medium text-stone-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('menus.edit', $menu) }}"
                                       class="rounded-lg border border-amber-300 px-3 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-50">
                                        Ubah
                                    </a>

                                    <form action="{{ route('menus.destroy', $menu) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <p class="font-medium text-stone-600">
                                    Belum ada menu yang ditemukan.
                                </p>
                                <p class="mt-1 text-xs text-stone-400">
                                    Tambahkan menu baru atau ubah kata pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Navigasi halaman --}}
        @if($menus->hasPages())
            <div class="border-t border-stone-100 px-5 py-4">
                {{ $menus->links() }}
            </div>
        @endif
    </div>

</div>
@endsection