<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 antialiased" x-data="{ sidebarOpen: true }">
<div class="min-h-screen lg:flex">
    <aside class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full transform bg-slate-900 transition-transform duration-200 lg:translate-x-0 lg:static"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex h-16 items-center gap-2 border-b border-slate-800 px-6">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 font-bold text-white">M</div>
            <div>
                <p class="text-sm font-semibold text-white leading-tight">{{ config('app.name') }}</p>
                <p class="text-xs text-slate-400">Settlement System</p>
            </div>
        </div>
        <nav class="mt-4 space-y-1 px-3 text-sm">
            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z">Dashboard</x-nav-link>
            <x-nav-link href="{{ route('transactions.index') }}" :active="request()->routeIs('transactions.*')" icon="M4 7h16M4 12h16M4 17h10">Transactions</x-nav-link>
            <x-nav-link href="{{ route('settlements.index') }}" :active="request()->routeIs('settlements.*')" icon="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">Settlements</x-nav-link>
            <x-nav-link href="{{ route('agents.index') }}" :active="request()->routeIs('agents.*')" icon="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z">Agents</x-nav-link>
            <x-nav-link href="{{ route('disputes.index') }}" :active="request()->routeIs('disputes.*')" icon="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">Disputes</x-nav-link>
            <x-nav-link href="{{ route('reports.index') }}" :active="request()->routeIs('reports.*')" icon="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">Reports</x-nav-link>
        </nav>
        <div class="absolute bottom-0 left-0 right-0 border-t border-slate-800 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">
                    <span>Logout ({{ Auth::user()->name }})</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex h-16 items-center gap-4 border-b border-slate-200 bg-white px-6">
            <button class="text-slate-600 lg:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Toggle sidebar">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
            <div class="ml-auto flex items-center gap-3">
                @if (request()->routeIs('reports.index'))
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">Live data</span>
                @endif
                <span class="hidden text-sm text-slate-500 sm:block">{{ \Carbon\Carbon::now()->format('d M Y') }}</span>
            </div>
        </header>

        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-emerald-200">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
