@php
    $routeName = request()->route()?->getName() ?? '';
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => $routeName === 'home'],
        ['label' => 'Kategori Sampah', 'route' => 'kategori.index', 'active' => str_starts_with($routeName, 'kategori') || str_starts_with($routeName, 'sampah')],
        ['label' => 'Scan Sampah', 'route' => 'scan', 'active' => $routeName === 'scan'],
        ['label' => 'Lokasi Penyaluran', 'route' => 'lokasi.index', 'active' => str_starts_with($routeName, 'lokasi')],
        ['label' => 'Tentang Kami', 'route' => 'about', 'active' => $routeName === 'about'],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-emerald-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 text-emerald-800 focus:outline-none">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm">
                <x-icon name="recycle" class="h-5 w-5" />
            </span>
            <span class="text-lg font-bold tracking-tight">PilahSampah</span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-emerald-50 text-emerald-800' => $link['active'],
                        'text-slate-600 hover:bg-stone-100 hover:text-slate-900' => ! $link['active'],
                    ])
                    @if($link['active']) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <form action="{{ route('search') }}" method="get" class="hidden md:flex items-center" role="search">
                <div class="relative">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari sampah..."
                        aria-label="Cari jenis sampah"
                        class="w-48 rounded-xl border border-slate-200 bg-stone-50 py-1.5 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-100 xl:w-56"
                    >
                    <x-icon name="search" class="pointer-events-none absolute left-2.5 top-2 h-4 w-4 text-slate-400" />
                </div>
            </form>

            <a
                href="{{ route('search') }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-stone-100 md:hidden"
                aria-label="Buka pencarian sampah"
            >
                <x-icon name="search" class="h-4 w-4" />
            </a>

            <button
                type="button"
                id="mobile-menu-toggle"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-stone-100 lg:hidden"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
            >
                <x-icon name="menu" class="h-5 w-5" />
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-4 py-3 lg:hidden">
        <form action="{{ route('search') }}" method="get" class="mb-3 flex gap-2" role="search">
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari jenis sampah (botol, kardus, baterai)..."
                aria-label="Cari jenis sampah"
                class="w-full rounded-xl border border-slate-200 bg-stone-50 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none"
            >
            <button type="submit" class="shrink-0 rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                Cari
            </button>
        </form>

        <nav class="grid gap-1" aria-label="Navigasi mobile">
            @foreach ($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'rounded-xl px-3.5 py-2.5 text-sm font-semibold',
                        'bg-emerald-50 text-emerald-800' => $link['active'],
                        'text-slate-700 hover:bg-stone-100' => ! $link['active'],
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('panduan.index') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-stone-100">
                Panduan Pemilahan
            </a>
        </nav>
    </div>
</header>
