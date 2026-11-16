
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

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-[#432719] text-[#fff8ef] lg:flex">

        <div class="border-b border-white/10 px-6 py-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#6c4228] text-2xl">
                    ☕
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

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-5">

            @if (auth()->user()->role === 'manajer')

                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#c5a991]">
                    Menu Manajer
                </p>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">⌂</span>
                    Dashboard
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">▤</span>
                    Transaksi
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">▦</span>
                    Menu
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">▧</span>
                    Resep
                </div>

                <a href="{{ route('ingredients.index') }}"
                   class="{{ request()->routeIs('ingredients.*') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">◈</span>
                    Bahan
                </a>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">⇩</span>
                    Stok Masuk
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">▥</span>
                    Laporan
                </div>

            @elseif (auth()->user()->role === 'kasir')

                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#c5a991]">
                    Menu Kasir
                </p>

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'bg-[#d6811c] font-semibold text-white shadow-md' : 'text-[#f4e9dd] hover:bg-white/10' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition">
                    <span class="w-5 text-center">⌂</span>
                    Dashboard
                </a>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">＋</span>
                    Transaksi Baru
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">▤</span>
                    Antrian Pesanan
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">◷</span>
                    Riwayat Transaksi
                </div>

                <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-4 py-3 text-sm text-[#d8c8b8]/60">
                    <span class="w-5 text-center">♙</span>
                    Reset Password
                </div>

            @endif

        </nav>

        {{-- LOGOUT --}}
        <div class="border-t border-white/10 p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-[#f4e9dd] transition hover:bg-red-500/20 hover:text-white">
                    <span class="w-5 text-center">⇥</span>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="min-h-screen lg:pl-64">

        {{-- HEADER --}}
        <header class="sticky top-0 z-20 border-b border-[#eadfce] bg-[#fffdf9]/95 backdrop-blur">
            <div class="flex min-h-[76px] items-center justify-between gap-4 px-5 sm:px-8">

                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#ad7950]">
                        Kedai Kopi Senja
                    </p>

                    <p class="mt-1 text-sm font-semibold text-[#4a3022]">
                        Panel {{ ucfirst(auth()->user()->role) }}
                    </p>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">

                    <div class="hidden text-right sm:block">
                        <p class="text-xs text-[#9b806c]">
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </p>
                    </div>

                    <div class="h-9 w-px bg-[#eadfce]"></div>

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

        <main class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 sm:py-9">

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

</body>
</html>
