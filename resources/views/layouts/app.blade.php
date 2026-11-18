
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Kopi Senja')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f7f0e7] text-[#402b20] antialiased">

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
        class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto bg-[#432719] text-[#fff8ef] shadow-xl transition-transform duration-300 ease-in-out lg:translate-x-0">

        {{-- LOGO DAN IDENTITAS --}}
        <div class="border-b border-white/10 px-6 py-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#6c4228] text-2xl">
                    &#9749;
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

            <div class="mt-5 inline-flex rounded-full bg-[#d6811c] px-4 py-1.5 text-xs font-bold text-white">
                {{ ucfirst(auth()->user()->role) }}
            </div>
        </div>

        {{-- NAVIGASI --}}
        <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-4 py-5">

            @if (auth()->user()->role === 'manajer')

                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#c5a991]">
                    Menu Manajer
                </p>

                {{-- DASHBOARD --}}
                <a
                    href="{{ route('dashboard') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('dashboard') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#8962;</span>
                    Dashboard
                </a>

                {{-- MENU --}}
                <a
                    href="{{ route('menus.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('menus.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#9638;</span>
                    Menu
                </a>

                {{-- RESEP --}}
                <a
                    href="{{ route('recipes.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('recipes.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#9775;</span>
                    Resep
                </a>

                {{-- BAHAN --}}
                <a
                    href="{{ route('ingredients.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('ingredients.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#9670;</span>
                    Bahan
                </a>

                {{-- IMPOR DATA CSV --}}
                <a
                    href="{{ route('data-import.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('data-import.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#8593;</span>
                    Impor Data CSV
                </a>

                {{-- STOK MASUK --}}
                <a
                    href="{{ route('stock-entries.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('stock-entries.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#8649;</span>
                    Stok Masuk
                </a>

                
                {{-- LAPORAN --}}
                <a
                    href="{{ route('reports.sales.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('reports.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#9635;</span>
                    Laporan
                </a>

            @elseif (auth()->user()->role === 'kasir')

                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#c5a991]">
                    Menu Kasir
                </p>

                <a
                    href="{{ route('dashboard') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('dashboard') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">&#8962;</span>
                    Dashboard
                </a>

                {{-- TRANSAKSI --}}
                <a
                    href="{{ route('orders.create') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('orders.create', 'orders.store') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#43;</span>
                    Transaksi Baru
                </a>

                    {{-- ANTRIAN PESANAN --}}
                    <a
                        href="{{ route('orders.index', ['status' => 'antrian']) }}"
                        data-sidebar-link
                        class="{{ request()->routeIs('orders.index') && request('status') === 'antrian'
                            ? 'bg-[#d6811c] font-semibold text-white shadow-md'
                            : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition"
                    >
                        <span class="w-5 text-center">&#9638;</span>
                        Antrian Pesanan
                    </a>

                {{-- RIWAYAT TRANSAKSI --}}
                <a
                    href="{{ route('orders.index', ['status' => 'riwayat']) }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('orders.index') && request('status') === 'riwayat'
                        ? 'bg-[#d6811c] font-semibold text-white shadow-md'
                        : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition"
                >
                    <span class="w-5 text-center">&#9834;</span>
                    Riwayat Transaksi
                </a>

                {{-- RESET PASSWORD PELANGGAN --}}
                <a
                    href="{{ route('customers.password-reset.index') }}"
                    data-sidebar-link
                    class="{{ request()->routeIs('customers.password-reset.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                    <span class="w-5 text-center">&#9671;</span>
                    Reset Password
                </a>


            @endif

            {{-- GANTI PASSWORD --}}
            <a
                href="{{ route('password.edit') }}"
                data-sidebar-link
                class="{{ request()->routeIs('password.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">

                <span class="w-5 text-center">&#128274;</span>
                Ganti Password
            </a>

        </nav>

        {{-- KELUAR --}}
        <div class="border-t border-white/10 p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#f4e9dd] transition hover:bg-red-500/20 hover:text-white">

                    <span class="w-5 text-center">&#10145;</span>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="min-h-screen lg:pl-64">

        {{-- HEADER --}}
        <header class="sticky top-0 z-20 border-b border-[#eadfce] bg-[#fffdf9]/95 backdrop-blur">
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
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#eadfce] bg-white text-[#603b25] transition hover:bg-[#f5e9dc] focus:outline-none focus:ring-2 focus:ring-[#d6811c] lg:hidden">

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
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#ad7950]">
                            Kedai Kopi Senja
                        </p>

                        <p class="mt-1 truncate text-sm font-semibold text-[#4a3022]">
                            Panel {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>

                </div>

                {{-- BAGIAN KANAN HEADER --}}
                <div class="flex shrink-0 items-center gap-2 sm:gap-5">

                    <div class="hidden text-right sm:block">
                        <p class="text-xs text-[#9b806c]">
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </p>
                    </div>

                    <div class="hidden h-9 w-px bg-[#eadfce] sm:block"></div>

                    <div class="flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#ead5bd] font-bold text-[#603b25]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-sm font-semibold text-[#493125]">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-[#9b806c]">
                                {{ ucfirst(auth()->user()->role) }}
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </header>

        {{-- ISI HALAMAN --}}
        <main class="mx-auto max-w-[1500px] px-4 py-6 sm:px-8 sm:py-9">

            @if (session('status'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

@else

    {{-- HALAMAN TAMU --}}
    <main class="min-h-screen bg-[#f7f0e7]">
        @yield('content')
    </main>

@endauth

{{-- PENGATUR SIDEBAR --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const toggle = document.getElementById('sidebar-toggle');

    if (!sidebar || !backdrop || !toggle) {
        return;
    }

    const isMobile = () => window.matchMedia('(max-width: 1023px)').matches;

    function bukaSidebar() {
        sidebar.classList.remove('-translate-x-full');

        backdrop.classList.remove('hidden');
        backdrop.setAttribute('aria-hidden', 'false');

        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu samping');

        document.body.classList.add('overflow-hidden');
    }

    function tutupSidebar() {
        sidebar.classList.add('-translate-x-full');

        backdrop.classList.add('hidden');
        backdrop.setAttribute('aria-hidden', 'true');

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu samping');

        document.body.classList.remove('overflow-hidden');
    }

    // Membuka dan menutup sidebar melalui hamburger.
    toggle.addEventListener('click', function () {
        const sedangTerbuka =
            toggle.getAttribute('aria-expanded') === 'true';

        if (sedangTerbuka) {
            tutupSidebar();
        } else {
            bukaSidebar();
        }
    });

    // Menutup sidebar ketika area gelap diklik.
    backdrop.addEventListener('click', tutupSidebar);

    // Menutup sidebar menggunakan tombol Escape.
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupSidebar();
        }
    });

    // Menutup sidebar setelah memilih halaman di layar kecil.
    sidebar.querySelectorAll('[data-sidebar-link]').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) {
                tutupSidebar();
            }
        });
    });

    // Menyesuaikan kondisi sidebar ketika ukuran layar berubah.
    window.addEventListener('resize', function () {
        if (!isMobile()) {
            tutupSidebar();
        }
    });
});
</script>

</body>
</html>
