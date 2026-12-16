<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Peralatan Kantor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-slate-300 antialiased">
    <header class="glass sticky top-0 z-40 border-b border-white/10">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
            <a href="{{ route('equipment.index') }}" class="group flex items-center gap-3 rounded-lg"
                aria-label="Katalog Peralatan Kantor — beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7h18v13H3z" />
                        <path d="M3 7l2-4h14l2 4" />
                        <path d="M9 12h6" />
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-[0.95rem] font-semibold text-white">Katalog Peralatan Kantor</span>
                    <span class="block text-[0.72rem] text-muted">Sistem inventaris internal</span>
                </span>
            </a>

            @auth
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <span class="block text-sm font-medium text-white">{{ auth()->user()->name }}</span>
                        <span
                            class="badge {{ auth()->user()->isAdmin() ? 'badge-role-admin' : 'badge-role' }} mt-0.5">
                            {{ auth()->user()->isAdmin() ? 'Admin' : 'Viewer' }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-8">
        @if (session('success'))
            <div class="alert alert-success mb-6 flex items-start justify-between gap-4" role="status"
                data-flash>
                <span class="flex items-start gap-2">
                    <svg class="mt-0.5 flex-none" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </span>
                <button type="button" class="flex-none opacity-70 hover:opacity-100"
                    data-flash-close aria-label="Tutup pesan">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto max-w-6xl px-4 pb-8 pt-4 text-center text-xs text-muted/70">
        Katalog Peralatan Kantor &middot; Uji Seleksi DDMS &middot; Data dikelola secara lokal
    </footer>

    @stack('scripts')
</body>

</html>
