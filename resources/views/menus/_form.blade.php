@if(isset($menu))
    <form action="{{ route('menus.update', $menu) }}" method="POST">
        @method('PUT')
@else
    <form action="{{ route('menus.store') }}" method="POST">
@endif

    @csrf

    <div class="space-y-5">

        {{-- Kode menu --}}
        <div>
            <label for="code" class="mb-2 block text-sm font-medium text-stone-700">
                Kode Menu <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                id="code"
                name="code"
                value="{{ old('code', $menu->code ?? '') }}"
                placeholder="Contoh: MNU-015"
                maxlength="30"
                required
                class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700 focus:ring-2 focus:ring-amber-100 @error('code') border-red-400 @enderror"
            >

            @error('code')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama menu --}}
        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-stone-700">
                Nama Menu <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $menu->name ?? '') }}"
                placeholder="Masukkan nama menu"
                maxlength="100"
                required
                class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700 focus:ring-2 focus:ring-amber-100 @error('name') border-red-400 @enderror"
            >

            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kategori --}}
        <div>
            <label for="category_id" class="mb-2 block text-sm font-medium text-stone-700">
                Kategori <span class="text-red-500">*</span>
            </label>

            <select
                id="category_id"
                name="category_id"
                required
                class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700 focus:ring-2 focus:ring-amber-100 @error('category_id') border-red-400 @enderror"
            >
                <option value="">Pilih kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $menu->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga jual --}}
        <div>
            <label for="selling_price" class="mb-2 block text-sm font-medium text-stone-700">
                Harga Jual <span class="text-red-500">*</span>
            </label>

            <div class="flex overflow-hidden rounded-xl border border-stone-300 focus-within:border-amber-700 focus-within:ring-2 focus-within:ring-amber-100">
                <span class="border-r border-stone-300 bg-stone-50 px-4 py-3 text-sm text-stone-500">
                    Rp
                </span>

                <input
                    type="number"
                    id="selling_price"
                    name="selling_price"
                    value="{{ old('selling_price', $menu->selling_price ?? '') }}"
                    placeholder="Contoh: 25000"
                    min="0.01"
                    step="0.01"
                    required
                    class="w-full border-0 px-4 py-3 text-sm outline-none focus:ring-0"
                >
            </div>

            @error('selling_price')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="is_active" class="mb-2 block text-sm font-medium text-stone-700">
                Status Menu <span class="text-red-500">*</span>
            </label>

            <select
                id="is_active"
                name="is_active"
                required
                class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-700"
            >
                <option value="1"
                    @selected(old('is_active', isset($menu) ? (int) $menu->is_active : 1) == 1)>
                    Aktif
                </option>

                <option value="0"
                    @selected(old('is_active', isset($menu) ? (int) $menu->is_active : 1) == 0)>
                    Nonaktif
                </option>
            </select>

            <p class="mt-1 text-xs text-stone-500">
                Menu nonaktif tidak dapat dipilih untuk pesanan.
            </p>

            @error('is_active')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- Tombol --}}
    <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-stone-100 pt-5">

        <a href="{{ route('menus.index') }}"
           class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-600 hover:bg-stone-50">
            Batal
        </a>

        <button type="submit"
                class="rounded-xl bg-amber-800 px-6 py-3 text-sm font-semibold text-white hover:bg-amber-900 transition">
            {{ isset($menu) ? 'Simpan Perubahan' : 'Simpan Menu' }}
        </button>

    </div>
</form>