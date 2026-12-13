<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Dashboard Admin') - {{ config('app.name', 'LaunTry') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-screen overflow-hidden bg-emerald-700 text-slate-900 antialiased">
        <div class="flex h-full">

            {{-- Sidebar --}}
            <aside class="flex flex-col p-5 text-white lg:w-64 lg:shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 border-b border-white/15 pb-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="3" />
                            <circle cx="12" cy="13" r="4.5" />
                            <path d="M8 6.5h2M14 6.5h2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="text-base font-semibold tracking-tight">{{ config('app.name', 'LaunTry') }}</span>
                </a>

                <nav class="mt-6 flex-1 space-y-1" aria-label="Navigasi Admin">
                    @php
                        $navBase = 'flex items-center gap-3 px-4 py-3 text-sm font-medium transition';
                        $navActive = 'relative -mr-5 rounded-l-full bg-white text-emerald-700';
                        $navIdle = 'rounded-xl text-white/90 hover:bg-white/10';
                    @endphp

                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="2" /><rect x="14" y="3" width="7" height="7" rx="2" />
                            <rect x="3" y="14" width="7" height="7" rx="2" /><rect x="14" y="14" width="7" height="7" rx="2" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.orders.*') ? $navActive : $navIdle }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="17" rx="3" /><path d="M8 3v3M16 3v3M4 10h16" stroke-linecap="round" />
                        </svg>
                        <span>Pesanan</span>
                    </a>

                    <a href="{{ route('admin.services.index') }}"
                       class="{{ $navBase }} {{ request()->routeIs('admin.services.*') ? $navActive : $navIdle }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 11V5a1 1 0 0 1 1-1h6l9 9-7 7-9-9Z" stroke-linejoin="round" />
                            <circle cx="8.5" cy="8.5" r="1.25" />
                        </svg>
                        <span>Layanan</span>
                    </a>
                </nav>

                {{-- Kartu akun --}}
                <div class="mt-6 rounded-2xl bg-white/10 p-4">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-white/70">{{ auth()->user()->email }}</p>
                    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                        @csrf
                        <button type="submit"
                                class="w-full cursor-pointer rounded-full bg-white px-4 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Panel utama --}}
            <div class="flex min-w-0 flex-1 flex-col bg-white lg:rounded-l-3xl">

                {{-- Header: tidak ikut scroll --}}
                <header class="flex shrink-0 items-center justify-between gap-4 border-b border-slate-100 px-6 py-4 lg:px-8">
                    <label class="flex flex-1 items-center gap-2 text-slate-500">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" stroke-linecap="round" />
                        </svg>
                        <input type="search" placeholder="Cari pesanan..."
                                class="w-full max-w-xs border-0 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </label>

                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->role->label() }}</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-700 text-sm font-semibold text-white">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <button type="button" class="relative text-slate-600" aria-label="Notifikasi">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6ZM10 19a2 2 0 0 0 4 0" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full bg-green-600"></span>
                        </button>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-6 lg:p-8">
                    @if (session('status'))
                        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <h1 class="text-3xl font-bold tracking-tight text-slate-900">@yield('page-title', 'Dashboard')</h1>
                        @yield('page-actions')
                    </div>

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
