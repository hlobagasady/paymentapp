<!DOCTYPE html>
<html lang="id" class="h-full" data-layout="main">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — KasirFnB</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:  { DEFAULT: '#16a34a', 50:'#f0fdf4', 100:'#dcfce7', 500:'#22c55e', 600:'#16a34a', 700:'#15803d', 800:'#166534' },
                        accent:   { DEFAULT: '#f59e0b', 400:'#fbbf24', 500:'#f59e0b', 600:'#d97706' },
                        danger:   { DEFAULT: '#dc2626', 100:'#fee2e2', 600:'#dc2626', 700:'#b91c1c' },
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    {{-- App CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="h-full bg-gray-50 font-sans text-gray-800">

{{-- Mobile overlay --}}
<div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden"></div>

<div class="flex h-full min-h-screen">

    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-100 shadow-sm
                  transform -translate-x-full transition-transform duration-300 ease-in-out
                  lg:static lg:translate-x-0 flex flex-col">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
            <div class="w-9 h-9 rounded-xl bg-primary-600 flex items-center justify-center shadow">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-gray-900 leading-tight">KasirFnB</p>
                <p class="text-xs text-gray-400 font-medium">Manajemen Keuangan</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            @php
                $navItems = [
                    ['route' => 'dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard', 'roles' => ['owner', 'kasir']],
                    ['route' => 'products.index', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'label' => 'Produk', 'roles' => ['owner', 'kasir']],
                    ['route' => 'ingredients.index', 'icon' => 'M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4', 'label' => 'Bahan Baku', 'roles' => ['owner']],
                    ['route' => 'transactions.index', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Transaksi', 'roles' => ['owner', 'kasir']],
                    ['route' => 'expenses.index', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'label' => 'Pengeluaran', 'roles' => ['owner']],
                    ['route' => 'expense-categories.index', 'icon' => 'M7 7h10M7 12h6m-6 5h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z', 'label' => 'Kategori Biaya', 'roles' => ['owner']],
                    ['route' => 'reports.index', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Laporan', 'roles' => ['owner']],
                    ['route' => 'stock-logs.index', 'icon' => 'M9 17v-2m3 2v-6m3 6V7m3 10H6a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h2l2 2h3a2 2 0 012 2v8a2 2 0 01-2 2z', 'label' => 'Stock Log', 'roles' => ['owner']],
                    ['route' => 'cashflows.index', 'icon' => 'M5 13l4 4L19 7', 'label' => 'Cashflow', 'roles' => ['owner']],
                ];
            @endphp

            @foreach($navItems as $item)
                @continue(! in_array(auth()->user()->role, $item['roles'], true))
                @php $active = request()->routeIs($item['route']) @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
                          {{ $active ? 'bg-primary-50 text-primary-700' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800' }}">
                    <svg class="w-5 h-5 {{ $active ? 'text-primary-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                    @if($active)
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-primary-500"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Footer sidebar --}}
        <div class="px-4 py-4 border-t border-gray-100 space-y-3">
            <div class="rounded-2xl bg-gray-50 px-3 py-3">
                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="text-xs uppercase tracking-wider text-gray-400">{{ auth()->user()->role }}</p>
            </div>
            <p class="text-xs text-gray-400 text-center">{{ now()->format('l, d M Y') }}</p>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-100 px-4 lg:px-6 py-4 flex items-center gap-4">
            <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 text-gray-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="flex-1">
                <h1 class="font-bold text-gray-900 text-lg leading-tight">@yield('page-title', 'Dashboard')</h1>
                @hasSection('page-subtitle')
                    <p class="text-xs text-gray-400 mt-0.5">@yield('page-subtitle')</p>
                @endif
            </div>

            <div class="flex items-center gap-2">
                @yield('header-actions')

                <a href="{{ route('transactions.create') }}"
                   class="hidden sm:flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Transaksi
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto p-4 lg:p-6">
            @if(config('demo.enabled'))
                <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p>
                            <span class="font-semibold">Mode Demo aktif.</span> Versi ini hanya membuka fitur produk dan transaksi. Fitur lanjutan tersedia di Full Version.
                        </p>
                        <a href="{{ route('pricing') }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition-colors">
                            {{ config('demo.upgrade_label') }}
                        </a>
                    </div>
                </div>
            @endif

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-4 flex items-center gap-3 bg-primary-50 border border-primary-200 text-primary-800 px-4 py-3 rounded-xl text-sm font-medium" id="flash-success">
                    <svg class="w-5 h-5 text-primary-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                    <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-primary-400 hover:text-primary-600">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 flex items-center gap-3 bg-danger-100 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium" id="flash-error">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1">
                        <p>{{ session('error') }}</p>
                        @if(session('upgrade_cta'))
                            <a href="{{ route('pricing') }}"
                               class="inline-flex items-center mt-2 px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition-colors">
                                {{ config('demo.upgrade_label') }}
                            </a>
                        @endif
                    </div>
                    <button onclick="document.getElementById('flash-error').remove()" class="ml-auto text-red-400 hover:text-red-600">✕</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Global App JS --}}
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
