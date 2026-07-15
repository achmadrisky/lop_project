<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Monitoring LOP — Telkom Witel Sulbagteng</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.head')
</head>
<body class="bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 min-h-screen flex flex-col antialiased">

    {{-- Navbar --}}
    <header class="border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-red-600 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 leading-tight">LOP Monitoring</p>
                    <p class="text-xs text-zinc-400 dark:text-zinc-500">Witel Sulbagteng</p>
                </div>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('am.dashboard') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                        Masuk ke Dashboard
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition-colors">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    <main class="flex-1 flex items-center">
        <div class="max-w-6xl mx-auto px-6 py-16 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                {{-- Teks --}}
                <div>
                    <span class="inline-block text-xs font-semibold text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950 px-3 py-1 rounded-full mb-6 tracking-wide uppercase">
                        Telkom Indonesia Witel Sulbagteng
                    </span>
                    <h1 class="text-4xl font-bold text-zinc-900 dark:text-zinc-50 leading-tight mb-4">
                        Sistem Monitoring<br>
                        <span class="text-red-600 dark:text-red-500">List of Project</span>
                    </h1>
                    <p class="text-base text-zinc-500 dark:text-zinc-400 leading-relaxed mb-8 max-w-md">
                        Platform pengelolaan dan monitoring data LOP untuk Account Manager dan Administrator Divisi Enterprise Service Telkom Witel Sulawesi Bagian Tengah.
                    </p>

                    <div class="flex items-center gap-4 flex-wrap">
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Masuk ke Sistem
                        </a>
                    </div>
                </div>

                {{-- Cards --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5 shadow-sm">
                        <div class="w-10 h-10 bg-red-50 dark:bg-red-950 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Kelola Project</p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 leading-relaxed">Input dan update data LOP secara real-time</p>
                    </div>

                    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5 shadow-sm">
                        <div class="w-10 h-10 bg-green-50 dark:bg-green-950 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Monitoring</p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 leading-relaxed">Pantau funnel dan status project per bulan</p>
                    </div>

                    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl p-5 shadow-sm">
                        <div class="w-10 h-10 bg-blue-50 dark:bg-blue-950 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Notifikasi</p>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500 leading-relaxed">Kirim laporan otomatis ke Telegram via N8N</p>
                    </div>

                    <div class="bg-red-600 dark:bg-red-700 rounded-2xl p-5 shadow-sm">
                        <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-white mb-1">Multi-role</p>
                        <p class="text-xs text-white/60 leading-relaxed">Akses terpisah untuk Admin dan AM</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <p class="text-xs text-zinc-400 dark:text-zinc-500">
                © {{ now()->year }} Telkom Indonesia · Witel Sulbagteng
            </p>
            <p class="text-xs text-zinc-400 dark:text-zinc-500">
                Magang Semester 6 · {{ now()->year }}
            </p>
        </div>
    </footer>

    @fluxScripts
</body>
</html>