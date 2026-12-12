@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('page-actions')
    <a href="#"
       class="inline-flex items-center gap-2 rounded-full bg-green-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Unduh laporan
    </a>
@endsection

@section('content')
    @php
        $periode        = $periode ?? '-';
        $harian         = $dailyRevenue ?? [];
        $hariIni        = $today ?? null;
        $pesananTerbaru = $recentOrders ?? [];
        $maks           = !empty($harian) ? (max($harian) ?: 1) : 1;
        $tampilPromo    = ($todayCount ?? 0) === 0;

        $badge = [
            'done'      => 'bg-green-100 text-green-800',
            'progress'  => 'bg-green-50 text-green-700',
            'waiting'   => 'bg-slate-100 text-slate-600',
            'cancelled' => 'bg-rose-50 text-rose-600',
        ];
    @endphp

    {{-- Ringkasan admin --}}
    <p class="-mt-4 mb-6 text-sm text-slate-500">
        Selamat datang, <span class="font-medium text-slate-900">{{ $admin->name }}</span> ·
        {{ $admin->role->label() }} ·
        <span class="{{ $admin->is_active ? 'text-green-800' : 'text-rose-600' }} font-medium">
            {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
        </span>
    </p>

    {{-- Grafik pendapatan --}}
    <section>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Periode:</span>
                <span class="inline-flex items-center gap-2 font-semibold text-slate-900">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="16" rx="3" /><path d="M8 3v4M16 3v4M4 11h16" stroke-linecap="round" />
                    </svg>
                    {{ $periode }}
                </span>
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-500">
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-green-700"></span>Hari ini</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-green-200"></span>Pendapatan</span>
            </div>
        </div>

        @if (empty($harian))
            <div class="mt-6 flex h-56 flex-col items-center justify-center rounded-2xl border border-dashed border-green-200 text-center">
                <p class="text-sm font-medium text-slate-500">Belum ada data pendapatan</p>
                <p class="mt-1 text-xs text-slate-400">Grafik akan muncul setelah ada pesanan pada periode ini.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto pr-16">
                <div class="flex min-w-[640px] gap-3">
                    {{-- Sumbu Y --}}
                    <div class="flex h-56 flex-col justify-between pt-1 text-xs text-slate-400">
                        @foreach ([1.0, 0.75, 0.5, 0.25, 0] as $p)
                            <span>Rp{{ number_format($maks * $p / 1000, 0, ',', '.') }}rb</span>
                        @endforeach
                    </div>

                    {{-- Batang --}}
                    <div class="flex-1">
                        <div class="relative flex h-56 items-end justify-between gap-2 border-b border-slate-100 pt-10">
                            @foreach ($harian as $tgl => $nilai)
                                @php $aktif = $tgl === $hariIni; @endphp
                                <div class="group relative flex h-full flex-1 items-end justify-center">
                                    <div class="w-6 rounded-t-md transition {{ $aktif ? 'bg-green-700' : 'bg-green-200 group-hover:bg-green-300' }}"
                                         style="height: {{ max(($nilai / $maks) * 100, 4) }}%"></div>

                                    <div class="pointer-events-none absolute hidden whitespace-nowrap rounded-xl bg-white px-3 py-2 text-center shadow-lg ring-1 ring-green-100 group-hover:block {{ $aktif ? '!block' : '' }}"
                                         style="bottom: calc({{ max(($nilai / $maks) * 100, 4) }}% + 0.5rem)">
                                        <p class="text-sm font-bold text-green-800">Rp{{ number_format($nilai, 0, ',', '.') }}</p>
                                        <p class="text-[10px] text-slate-400">Total per hari</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3 flex justify-between gap-2 text-xs text-slate-400">
                            @foreach ($harian as $tgl => $nilai)
                                <span class="flex-1 text-center {{ $tgl === $hariIni ? 'font-bold text-slate-900' : '' }}">{{ \Carbon\Carbon::parse($tgl)->format('j') }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- Pesanan terbaru + kartu promo --}}
    <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="{{ $tampilPromo ? 'lg:col-span-2' : 'lg:col-span-3' }}">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-900">Pesanan terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-green-700 hover:text-green-800">
                    Lihat semua
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>

            @if (empty($pesananTerbaru))
                <div class="mt-3 border-t border-slate-100 py-10 text-center">
                    <p class="text-sm font-medium text-slate-500">Belum ada pesanan</p>
                    <p class="mt-1 text-xs text-slate-400">Pesanan baru akan tampil di sini.</p>
                </div>
            @else
                <ul class="mt-3 divide-y divide-slate-100 border-t border-slate-100">
                    @foreach ($pesananTerbaru as $o)
                        <li class="flex flex-wrap items-center gap-x-4 gap-y-2 py-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-green-100 text-xs font-bold text-green-800">
                                {{ strtoupper(mb_substr($o['pelanggan'], 0, 1)) }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $o['pelanggan'] }}</p>
                                <p class="truncate text-xs text-slate-400">{{ $o['kode'] }} · {{ $o['info'] }}</p>
                            </div>

                            <span class="rounded-md px-3 py-1 text-xs font-medium {{ $badge[$o['tone']] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $o['status'] }}
                            </span>

                            <span class="w-24 text-right text-sm font-medium text-slate-900">
                                Rp{{ number_format($o['total'], 0, ',', '.') }}
                            </span>

                            <span class="hidden w-28 text-xs text-slate-400 sm:block">{{ $o['waktu'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Kartu promo: hanya tampil saat belum ada pesanan hari ini --}}
        @if ($tampilPromo)
            <aside class="relative overflow-hidden rounded-3xl bg-green-50 p-6">
                <h3 class="text-base font-bold text-green-900">Pesanan sedang sepi!</h3>
                <p class="mt-2 max-w-[11rem] text-xs leading-relaxed text-green-900/70">
                    Buat promo diskon dadakan untuk menaikkan jumlah cucian hari ini.
                </p>
                <a href="#"
                   class="mt-4 inline-block rounded-full bg-green-700 px-5 py-2 text-xs font-semibold text-white transition hover:bg-green-800">
                    Buat promo
                </a>

                <div class="pointer-events-none absolute -bottom-6 -right-6 h-32 w-32 rounded-full bg-green-200"></div>
                <div class="pointer-events-none absolute -bottom-4 right-16 h-20 w-20 rounded-full bg-green-300/70"></div>
            </aside>
        @endif
    </div>
@endsection
