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
    <body class="min-h-screen bg-canvas text-ink antialiased">
        <a href="#main-content"
           class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-paper">
            Lewati ke konten
        </a>

        {{-- Top bar: mobile only --}}
        <header data-admin-topbar class="sticky top-0 z-30 flex items-center justify-between border-b border-line bg-paper/95 px-4 py-3 backdrop-blur lg:hidden">
            <x-brand />

            <button type="button"
                    data-sidebar-toggle
                    aria-expanded="false"
                    aria-controls="admin-sidebar"
                    class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-md border border-line text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                <span class="sr-only">Buka menu navigasi</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                </svg>
            </button>
        </header>

        <div class="lg:flex">
            <div data-sidebar-backdrop class="fixed inset-0 z-40 hidden bg-ink/45 lg:hidden"></div>

            {{-- Sidebar --}}
            <aside id="admin-sidebar"
                   data-sidebar
                   class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-line bg-canvas px-4 py-5 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:w-[248px] lg:translate-x-0 lg:px-5 lg:py-6">
                <div class="flex items-center justify-between gap-3">
                    <x-brand />
                    <button type="button"
                            data-sidebar-close
                            class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-md text-muted transition hover:bg-wash hover:text-ink lg:hidden">
                        <span class="sr-only">Tutup menu</span>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>

                <nav class="mt-9 space-y-1" aria-label="Navigasi Admin">
                    <p class="px-3 pb-2 text-[11px] font-medium text-muted">Menu kerja</p>

                    @php
                        $navBase = 'group flex min-h-11 items-center gap-2.5 rounded-md px-3 py-3 text-[13.5px] font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30';
                        $navActive = 'bg-brand-soft text-brand-deep';
                        $navIdle = 'text-ink-soft hover:bg-wash hover:text-ink';
                    @endphp

                    <a href="{{ route('admin.dashboard') }}"
                       @class([$navBase, $navActive => request()->routeIs('admin.dashboard'), $navIdle => ! request()->routeIs('admin.dashboard')])
                       @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                       @class([$navBase, $navActive => request()->routeIs('admin.orders.*'), $navIdle => ! request()->routeIs('admin.orders.*')])
                       @if (request()->routeIs('admin.orders.*')) aria-current="page" @endif>
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M5 4.5h14v16H5z" stroke-linejoin="round" />
                            <path d="M8 3v3M16 3v3M8.5 10h7M8.5 14h7M8.5 18h4" stroke-linecap="round" />
                        </svg>
                        <span>Pesanan</span>
                    </a>

                    <a href="{{ route('admin.services.index') }}"
                       @class([$navBase, $navActive => request()->routeIs('admin.services.*'), $navIdle => ! request()->routeIs('admin.services.*')])
                       @if (request()->routeIs('admin.services.*')) aria-current="page" @endif>
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M4 11V5a1 1 0 0 1 1-1h6l9 9-7 7-9-9Z" stroke-linejoin="round" />
                            <circle cx="8.5" cy="8.5" r="1.25" />
                        </svg>
                        <span>Layanan</span>
                    </a>
                </nav>

                <div class="mt-auto border-t border-line pt-4">
                    <p class="truncate text-[13px] font-semibold text-ink">{{ auth()->user()->name }}</p>
                    <p class="mt-0.5 truncate text-xs text-muted">{{ auth()->user()->email }}</p>

                    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                        @csrf
                        <button type="submit"
                                class="inline-flex min-h-11 cursor-pointer items-center gap-1.5 rounded-md px-1 text-xs font-medium text-muted transition hover:text-rose-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M14 8V5H5v14h9v-3M10 12h10m0 0-3-3m3 3-3 3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main panel --}}
            <div class="min-w-0 flex-1 bg-paper">
                <main id="main-content" class="px-4 py-8 sm:px-6 lg:px-10 lg:py-10">
                    <div class="mx-auto w-full max-w-6xl">
                        @if (session('status'))
                            <div class="mb-6 flex items-start gap-2.5 rounded-md border border-emerald-200 bg-emerald-50/70 px-4 py-3 text-sm text-emerald-800" role="status">
                                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" />
                                    <path d="m8.5 12.25 2.25 2.25 4.75-5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-6 flex items-start gap-2.5 rounded-md border border-rose-200 bg-rose-50/70 px-4 py-3 text-sm text-rose-800" role="alert">
                                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" />
                                    <path d="M12 7.5v5M12 16.25v.25" stroke-linecap="round" />
                                </svg>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        <header class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
                            <div class="min-w-0">
                                <h1 class="text-[26px] font-semibold leading-tight tracking-[-0.025em] text-ink">@yield('page-title', 'Dashboard')</h1>
                                @hasSection('page-description')
                                    <p class="mt-1.5 max-w-xl text-[13px] leading-relaxed text-muted">@yield('page-description')</p>
                                @endif
                            </div>

                            @hasSection('page-actions')
                                <div class="flex shrink-0 flex-wrap items-center gap-2">
                                    @yield('page-actions')
                                </div>
                            @endif
                        </header>

                        <div class="mt-7">
                            @yield('content')
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <x-confirm-dialog />
    </body>
</html>
