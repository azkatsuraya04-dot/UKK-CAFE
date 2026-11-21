
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Kopi Senja')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="app-body min-h-screen antialiased">

@auth
<div class="min-h-screen">

    {{-- LATAR GELAP SAAT SIDEBAR DIBUKA DI LAYAR KECIL --}}
    <button
        type="button"
        id="sidebar-backdrop"
        aria-label="Tutup menu samping"
        aria-hidden="true"
        class="fixed inset-0 z-30 hidden bg-black/50 backdrop-blur-[2px] lg:hidden">
    </button>

    {{-- SIDEBAR --}}
    <aside
        id="app-sidebar"
        aria-label="Navigasi utama"
        class="app-sidebar fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto text-[#fff9f7] shadow-xl transition-transform duration-300 ease-in-out lg:translate-x-0">

        {{-- LOGO DAN IDENTITAS --}}
        <div class="border-b border-white/10 px-6 py-6">
            <div class="flex items-center gap-3">
                <div class="cafe-brand-mark flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/10">
                    <svg class="h-7 w-7" viewBox="0 0 32 32" aria-hidden="true" fill="none">
                        <path d="M6 12h17v7.5A6.5 6.5 0 0 1 16.5 26h-4A6.5 6.5 0 0 1 6 19.5V12Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M23 14h2.2a3.3 3.3 0 0 1 0 6.6H23M10 8c0-1.5 1.4-1.8 1.4-3.3M16 8c0-1.5 1.4-1.8 1.4-3.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        <path d="M8 29h17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity=".65"/>
                    </svg>
                </div>

                <div>
                    <h1 class="font-serif text-lg font-bold leading-tight">
                        Kedai Kopi
                    </h1>
                    <p class="font-serif text-lg font-bold leading-tight">
                        Senja
                    </p>
                </div>
            </div>

            <div class="mt-5 inline-flex rounded-full bg-[#ad626c] px-4 py-1.5 text-xs font-bold text-white">
                {{ ucfirst(auth()->user()->role) }}
            </div>
        </div>

        {{-- NAVIGASI --}}
        <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-4 py-5">

            @if (auth()->user()->role === 'manajer')

                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#d8b8b5]">
                    Menu Manajer
                </p>

                {{-- DASHBOARD --}}
                <a
                    href="{{ route('dashboard') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('dashboard') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#8962;</span>
                    Dashboard
                </a>

                {{-- MENU --}}
                <a
                    href="{{ route('menus.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('menus.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#9638;</span>
                    Menu
                </a>

                {{-- RESEP --}}
                <a
                    href="{{ route('recipes.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('recipes.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#9775;</span>
                    Resep
                </a>

                {{-- BAHAN --}}
                <a
                    href="{{ route('ingredients.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('ingredients.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#9670;</span>
                    Bahan
                </a>

                {{-- IMPOR DATA CSV --}}
                <a
                    href="{{ route('data-import.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('data-import.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#8593;</span>
                    Impor Data CSV
                </a>

                {{-- STOK MASUK --}}
                <a
                    href="{{ route('stock-entries.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('stock-entries.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#8649;</span>
                    Stok Masuk
                </a>

                
                {{-- LAPORAN --}}
                <a
                    href="{{ route('reports.sales.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('reports.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#9635;</span>
                    Laporan
                </a>

            @elseif (auth()->user()->role === 'kasir')

                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#d8b8b5]">
                    Menu Kasir
                </p>

                <a
                    href="{{ route('dashboard') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('dashboard') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#8962;</span>
                    Dashboard
                </a>

                {{-- TRANSAKSI --}}
                <a
                    href="{{ route('orders.create') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('orders.create', 'orders.store') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#43;</span>
                    Transaksi Baru
                </a>

                    {{-- ANTRIAN PESANAN --}}
                    <a
                        href="{{ route('orders.index', ['status' => 'antrian']) }}"
                        data-sidebar-link
                        class="{{ request()->routeIs('orders.index') && request('status') === 'antrian'
                            ? 'bg-[#ad626c] font-semibold text-white shadow-md'
                            : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition"
                    >
                        <span class="w-5 text-center">&#9638;</span>
                        Antrian Pesanan
                    </a>

                {{-- RIWAYAT TRANSAKSI --}}
                <a
                    href="{{ route('orders.index', ['status' => 'riwayat']) }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('orders.index') && request('status') === 'riwayat'
                        ? 'bg-[#ad626c] font-semibold text-white shadow-md'
                        : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition"
                >
                    <span class="w-5 text-center">&#9834;</span>
                    Riwayat Transaksi
                </a>

                {{-- RESET PASSWORD PELANGGAN --}}
                <a
                    href="{{ route('customers.password-reset.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('customers.password-reset.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#9671;</span>
                    Reset Password
                </a>


            @endif

            {{-- GANTI PASSWORD --}}
            <a
                href="{{ route('password.edit') }}"
                data-sidebar-link
                class="{{ request()->routeIs('password.*') ? 'bg-[#ad626c] font-semibold text-white shadow-md' : 'text-[#fbf0ed] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                <span class="flex w-5 justify-center">
                    <svg class="cafe-line-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="5" y="10" width="14" height="11" rx="2" />
                        <path d="M8 10V7a4 4 0 1 1 8 0v3" />
                    </svg>
                </span>
                Ganti Password
            </a>

        </nav>

        {{-- KELUAR --}}
        <div class="border-t border-white/10 p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#fbf0ed] transition hover:bg-red-500/20 hover:text-white">

                    <span class="w-5 text-center">&#10145;</span>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="min-h-screen lg:pl-64">

        {{-- HEADER --}}
        <header class="app-topbar sticky top-0 z-20 border-b backdrop-blur">
            <div class="flex min-h-[76px] items-center justify-between gap-3 px-4 sm:px-8">

                {{-- BAGIAN KIRI HEADER --}}
                <div class="flex min-w-0 items-center gap-3">

                    {{-- TOMBOL HAMBURGER --}}
                    <button
                        type="button"
                        id="sidebar-toggle"
                        data-sidebar-toggle
                        aria-label="Buka menu samping"
                        aria-controls="app-sidebar"
                        aria-expanded="false"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#ecdadd] bg-white text-[#754248] transition hover:bg-[#f7e8e6] focus:outline-none focus:ring-2 focus:ring-[#ad626c] lg:hidden">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#b06f73]">
                            Kedai Kopi Senja
                        </p>

                        <p class="mt-1 truncate text-sm font-semibold text-[#4a3033]">
                            Panel {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>

                </div>

                {{-- BAGIAN KANAN HEADER --}}
                <div class="flex shrink-0 items-center gap-2 sm:gap-5">

                    <div class="hidden text-right sm:block">
                        <p class="text-xs text-[#9a7b80]">
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </p>
                    </div>

                    <div class="hidden h-9 w-px bg-[#ecdadd] sm:block"></div>

                    <div class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f2ddda] font-bold text-[#754248]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-sm font-semibold text-[#4a3033]">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-[#9a7b80]">
                                {{ ucfirst(auth()->user()->role) }}
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </header>

        {{-- ISI HALAMAN --}}
        <main class="app-content mx-auto max-w-[1500px] px-4 py-6 sm:px-8 sm:py-9">

            @if (session('status'))
                <div data-dismissible-alert role="status" class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-800">
                    <span>{{ session('status') }}</span>
                    <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup pesan">×</button>
                </div>
            @endif

            @if (session('error'))
                <div data-dismissible-alert role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-800">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="alert-dismiss" data-dismiss-alert aria-label="Tutup pesan">×</button>
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

    {{-- Modal konfirmasi pembatalan pesanan untuk halaman antrean dan struk. --}}
    <dialog
        id="cancel-order-dialog"
        class="cafe-confirm-dialog"
        aria-labelledby="cancel-order-dialog-title"
        aria-describedby="cancel-order-dialog-description">
        <div class="cafe-confirm-card">
            <div class="cafe-confirm-icon" aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 8v4m0 4h.01" />
                    <path d="M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" />
                </svg>
            </div>

            <p class="cafe-confirm-eyebrow">Konfirmasi pesanan</p>
            <h2 id="cancel-order-dialog-title" class="cafe-confirm-title">Batalkan pesanan?</h2>
            <p id="cancel-order-dialog-description" class="cafe-confirm-description">
                Pesanan <strong data-cancel-order-number class="font-semibold text-[#68454a]"></strong> akan dibatalkan.
                Stok bahan yang digunakan pada pesanan ini akan dikembalikan.
            </p>

            <div class="cafe-confirm-actions">
                <button type="button" data-close-cancel-dialog class="cafe-confirm-button cafe-confirm-button-secondary">
                    Kembali
                </button>
                <button type="button" id="confirm-cancel-order" class="cafe-confirm-button cafe-confirm-button-danger">
                    Ya, batalkan
                </button>
            </div>
        </div>
    </dialog>

@else

    {{-- HALAMAN TAMU --}}
    <main class="app-guest-main min-h-screen">
        @yield('content')
    </main>

@endauth



</body>
</html>
