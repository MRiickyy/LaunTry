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
    <body class="min-h-screen bg-canvas text-ink antialiased">
        <div class="grid min-h-screen lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
            {{-- Brand panel --}}
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-brand-deep px-10 py-10 text-paper lg:flex xl:px-14 xl:py-12">
                <x-brand light />

                <div class="relative my-12 max-w-md">
                    <p class="text-[11px] font-medium text-paper/55">Panel operasional laundry</p>
                    <h1 class="mt-3 text-[32px] font-semibold leading-[1.15] tracking-[-0.03em] text-paper xl:text-[38px]">
                        Catatan cucian yang rapi, dari terima sampai diambil.
                    </h1>
                    <p class="mt-4 max-w-sm text-[13px] leading-relaxed text-paper/65">
                        Satu tempat untuk memantau pesanan, status pengerjaan, dan layanan yang tersedia.
                    </p>

                    {{-- Contoh nota --}}
                    <div class="relative mt-9 w-[300px] -rotate-1 rounded-md bg-paper p-5 text-ink shadow-[0_18px_50px_-18px_rgba(0,0,0,0.55)]">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[10px] font-medium text-muted">LaunTry</p>
                                <p class="mt-0.5 font-mono text-[11px] tracking-wide text-ink-soft">LT-2026-0142</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Siap diambil
                            </span>
                        </div>

                        <div class="mt-4 border-t border-dashed border-line-strong pt-4">
                            <div class="flex items-baseline justify-between gap-4">
                                <div>
                                    <p class="text-[12px] font-medium text-ink">Cuci Kering Setrika</p>
                                    <p class="mt-0.5 text-[10px] text-muted">3,5 kg &times; Rp 7.000 / kg</p>
                                </div>
                                <p class="text-[12px] font-medium text-ink tabular-nums">Rp 24.500</p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-baseline justify-between border-t border-line pt-3">
                            <p class="text-[10px] text-muted">Total</p>
                            <p class="text-[14px] font-semibold text-ink tabular-nums">Rp 24.500</p>
                        </div>

                        <div class="mt-4 flex h-5 items-end gap-[3px]" aria-hidden="true">
                            @foreach ([3, 1, 2, 4, 1, 3, 2, 1, 4, 2, 3, 1, 2, 4, 1, 3] as $bar)
                                <span class="w-[3px] rounded-sm bg-ink/15" style="height: {{ $bar * 25 }}%"></span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <p class="text-[11px] text-paper/45">LaunTry &middot; Sistem administrasi laundry</p>
            </aside>

            {{-- Form panel --}}
            <main class="flex items-center justify-center px-4 py-10 sm:px-8">
                <div class="w-full max-w-[360px]">
                    <div class="mb-10 flex justify-center lg:hidden">
                        <x-brand />
                    </div>

                    @yield('content')

                    <p class="mt-8 text-center text-[11px] text-muted">
                        Akses khusus staf LaunTry.
                    </p>
                </div>
            </main>
        </div>

        @stack('scripts')
    </body>
</html>
