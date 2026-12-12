<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Masuk Admin') - {{ config('app.name', 'LaunTry') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
            <div class="w-full max-w-md">
                <div class="mb-6 flex flex-col items-center text-center">
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-sky-600 text-white shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="3" />
                            <circle cx="12" cy="13" r="4.5" />
                            <path d="M8 6.5h2M14 6.5h2" stroke-linecap="round" />
                        </svg>
                    </div>
                    <span class="text-xl font-semibold tracking-tight text-slate-900">{{ config('app.name', 'LaunTry') }}</span>
                    <span class="mt-1 text-sm text-slate-500">Sistem Administrasi Laundry</span>
                </div>

                <main class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    @yield('content')
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
