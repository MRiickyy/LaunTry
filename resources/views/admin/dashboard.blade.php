@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-description', 'Selamat datang kembali, '.$admin->name.'. Berikut ringkasan operasional laundry 14 hari terakhir.')

@section('page-actions')
    <a href="{{ route('admin.orders.create') }}"
       class="inline-flex min-h-11 items-center gap-2 rounded-md bg-brand px-3.5 py-2 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke-linecap="round" />
        </svg>
        Pesanan Baru
    </a>
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex min-h-11 items-center gap-2 rounded-md border border-line-strong bg-paper px-3.5 py-2 text-[13px] font-medium text-ink transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
        Lihat pesanan
        <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M5 12h14m0 0-6-6m6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </a>
@endsection

@section('content')
    @php
        $harian         = $dailyRevenue ?? [];
        $hariIni        = $today ?? now()->toDateString();
        $pesananTerbaru = $recentOrders ?? [];
        $maks           = ! empty($harian) ? (max($harian) ?: 1) : 1;
        $pendapatanHariIni = (int) ($harian[$hariIni] ?? 0);
    @endphp

    <dl class="grid grid-cols-2 gap-px border-y border-line bg-line sm:grid-cols-4">
        <x-metric label="Pendapatan periode" :value="'Rp '.number_format($totalRevenue ?? 0, 0, ',', '.')" note="14 hari terakhir" />
        <x-metric label="Pendapatan hari ini" :value="'Rp '.number_format($pendapatanHariIni, 0, ',', '.')" :note="$todayCount.' pesanan masuk'" />
        <x-metric label="Sedang diproses" :value="number_format($summary['in_progress'] ?? 0, 0, ',', '.')" note="Diterima hingga disetrika" />
        <x-metric label="Siap diambil" :value="number_format($summary['ready'] ?? 0, 0, ',', '.')" note="Menunggu pelanggan" />
    </dl>

    {{-- Grafik pendapatan --}}
    <section class="mt-9">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Pendapatan harian</h2>
                <p class="mt-1 text-xs text-muted">Periode {{ $periode }}</p>
            </div>
            <div class="text-right">
                <p class="text-[11px] font-medium text-muted">Rata-rata</p>
                <p class="mt-1 text-[15px] font-semibold text-ink tabular-nums">
                    Rp {{ number_format((int) round(($totalRevenue ?? 0) / max(count($harian), 1)), 0, ',', '.') }} / hari
                </p>
            </div>
        </div>

        @if (array_sum($harian) === 0)
            <div class="mt-6 flex h-52 flex-col items-center justify-center rounded-md border border-dashed border-line-strong text-center">
                <p class="text-sm font-medium text-ink-soft">Belum ada pendapatan pada periode ini</p>
                <p class="mt-1 text-xs text-muted">Grafik akan terisi setelah pesanan masuk.</p>
            </div>
        @else
            <div class="mt-6 flex gap-4">
                {{-- Sumbu Y --}}
                <div class="flex h-[220px] flex-col justify-between pb-px text-right text-[10px] text-muted tabular-nums">
                    <span>Rp{{ number_format($maks / 1000, 0, ',', '.') }}rb</span>
                    <span>Rp{{ number_format($maks / 2 / 1000, 0, ',', '.') }}rb</span>
                    <span>Rp0</span>
                </div>

                <div class="min-w-0 flex-1">
                    <div class="relative h-[220px] border-b border-line">
                        <div class="pointer-events-none absolute inset-x-0 top-0 border-t border-dashed border-line" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute inset-x-0 top-1/2 border-t border-dashed border-line" aria-hidden="true"></div>

                        <div class="relative flex h-full items-end justify-between gap-1.5 sm:gap-2">
                            @foreach ($harian as $tgl => $nilai)
                                @php $aktif = $tgl === $hariIni; @endphp
                                <div class="group flex h-full flex-1 items-end justify-center">
                                    <div @class([
                                            'w-full max-w-7 rounded-t-[3px] transition-colors',
                                            'bg-brand' => $aktif,
                                            'bg-stone-300 group-hover:bg-stone-400' => ! $aktif,
                                        ])
                                        style="height: {{ max(($nilai / $maks) * 100, 2) }}%"
                                        title="{{ \Carbon\Carbon::parse($tgl)->locale('id')->translatedFormat('j M') }}: Rp {{ number_format($nilai, 0, ',', '.') }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-2 flex justify-between gap-1.5 text-[10px] text-muted tabular-nums sm:gap-2">
                        @foreach ($harian as $tgl => $nilai)
                            <span @class([
                                'flex-1 text-center',
                                'font-semibold text-ink' => $tgl === $hariIni,
                            ])>{{ \Carbon\Carbon::parse($tgl)->format('j') }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center gap-4 text-[11px] text-muted">
                <span class="flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-sm bg-brand"></span>
                    Hari ini
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-sm bg-stone-300"></span>
                    Hari sebelumnya
                </span>
            </div>
        @endif
    </section>

    {{-- Pesanan terbaru --}}
    <section class="mt-10">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Pesanan terbaru</h2>
                <p class="mt-1 text-xs text-muted">Lima pesanan yang terakhir masuk.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex min-h-11 items-center gap-1 text-xs font-medium text-brand transition hover:text-brand-deep">
                Lihat semua
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        @if (empty($pesananTerbaru))
            <div class="mt-4 border-y border-line py-10 text-center">
                <p class="text-sm font-medium text-ink-soft">Belum ada pesanan</p>
                <p class="mt-1 text-xs text-muted">Pesanan baru akan tampil di sini.</p>
            </div>
        @else
            <div class="mt-4 overflow-x-auto border-y border-line">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-line">
                            <th scope="col" class="py-2.5 pr-3 text-[11px] font-medium text-muted">Pesanan</th>
                            <th scope="col" class="hidden py-2.5 pr-4 text-[11px] font-medium text-muted sm:table-cell">Pelanggan</th>
                            <th scope="col" class="hidden py-2.5 pr-4 text-[11px] font-medium text-muted sm:table-cell">Layanan</th>
                            <th scope="col" class="py-2.5 pr-3 text-[11px] font-medium text-muted">Status</th>
                            <th scope="col" class="py-2.5 text-right text-[11px] font-medium text-muted">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesananTerbaru as $o)
                            <tr class="border-b border-line/70 last:border-0">
                                <td class="whitespace-nowrap py-3.5 pr-3 align-top">
                                    <p class="text-xs font-medium text-ink tabular-nums">{{ $o['kode'] }}</p>
                                    <p class="mt-0.5 text-[11px] text-muted">{{ $o['waktu'] }}</p>
                                    <p class="mt-1 text-xs font-medium text-ink-soft sm:hidden">{{ $o['pelanggan'] }}</p>
                                </td>
                                <td class="hidden max-w-[160px] py-3.5 pr-4 align-top sm:table-cell">
                                    <p class="truncate text-[13px] font-medium text-ink">{{ $o['pelanggan'] }}</p>
                                </td>
                                <td class="hidden max-w-[260px] py-3.5 pr-4 align-top sm:table-cell">
                                    <p class="truncate text-xs text-ink-soft">{{ $o['info'] }}</p>
                                </td>
                                <td class="whitespace-nowrap py-3.5 pr-3 align-top">
                                    <x-status :tone="$o['tone']">{{ $o['status'] }}</x-status>
                                </td>
                                <td class="whitespace-nowrap py-3.5 text-right align-top text-[13px] font-medium text-ink tabular-nums">
                                    Rp {{ number_format($o['total'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
