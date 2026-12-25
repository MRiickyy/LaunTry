@extends('layouts.admin')

@use('App\Enums\OrderStatus')

@section('title', 'Pesanan & Riwayat Pencucian')
@section('page-title', 'Pesanan')
@section('page-description', 'Riwayat pencucian, status pengerjaan, dan pembayaran pelanggan.')

@section('page-actions')
    <a href="{{ route('admin.orders.create') }}"
       class="inline-flex min-h-11 items-center gap-2 rounded-md bg-brand px-3.5 py-2 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke-linecap="round" />
        </svg>
        Pesanan Baru
    </a>
@endsection

@section('content')
    <dl class="grid grid-cols-2 gap-px border-y border-line bg-line sm:grid-cols-4">
        <x-metric label="Total pesanan" :value="number_format($summary['total'], 0, ',', '.')" :note="$summary['cancelled'].' dibatalkan'" />
        <x-metric label="Dalam proses" :value="number_format($summary['in_progress'], 0, ',', '.')" note="Diterima hingga disetrika" />
        <x-metric label="Siap diambil" :value="number_format($summary['ready'], 0, ',', '.')" note="Menunggu pelanggan" />
        <x-metric label="Selesai" :value="number_format($summary['completed'], 0, ',', '.')" note="Sudah diambil" />
    </dl>

    <section class="mt-8">
        <form method="GET" action="{{ route('admin.orders.index') }}"
              class="grid gap-3 border-b border-line pb-5 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_170px_170px_auto] lg:items-end">
            <div>
                <label for="search" class="block text-[11px] font-medium text-muted">Cari pesanan</label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.25" />
                            <path d="m15.75 15.75 3.5 3.5" stroke-linecap="round" />
                        </svg>
                    </span>
                    <input
                        id="search"
                        name="search"
                        type="search"
                        value="{{ $filters['search'] }}"
                        placeholder="No. pesanan, nama pelanggan, atau telepon"
                        class="block h-11 w-full rounded-md border border-line-strong bg-paper py-2 pl-9 pr-3 text-[13px] text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    >
                </div>
            </div>

            <div>
                <label for="status" class="block text-[11px] font-medium text-muted">Status</label>
                <select
                    id="status"
                    name="status"
                    class="mt-1.5 block h-11 w-full rounded-md border border-line-strong bg-paper px-3 text-[13px] text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="payment" class="block text-[11px] font-medium text-muted">Pembayaran</label>
                <select
                    id="payment"
                    name="payment"
                    class="mt-1.5 block h-11 w-full rounded-md border border-line-strong bg-paper px-3 text-[13px] text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option value="">Semua pembayaran</option>
                    @foreach ($paymentStatuses as $paymentStatus)
                        <option value="{{ $paymentStatus->value }}" @selected($filters['payment'] === $paymentStatus->value)>{{ $paymentStatus->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                <button type="submit"
                        class="inline-flex h-11 flex-1 cursor-pointer items-center justify-center rounded-md bg-ink px-4 text-[13px] font-medium text-paper transition hover:bg-ink-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 lg:flex-none">
                    Terapkan
                </button>
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex h-11 flex-1 items-center justify-center rounded-md border border-line-strong bg-paper px-4 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 lg:flex-none">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="mt-6">
        <div class="flex flex-wrap items-end justify-between gap-3 pb-3">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Daftar pesanan</h2>
                <p class="mt-1 text-xs text-muted">Menampilkan {{ number_format($orders->total(), 0, ',', '.') }} pesanan</p>
            </div>

            @if (collect($filters)->filter()->isNotEmpty())
                <a href="{{ route('admin.orders.index') }}" class="inline-flex min-h-11 items-center text-xs font-medium text-muted underline decoration-line-strong underline-offset-4 transition hover:text-ink">
                    Hapus filter
                </a>
            @endif
        </div>

        <div class="hidden overflow-x-auto border-y border-line md:block">
            <table class="w-full min-w-[780px] text-left">
                <thead>
                    <tr class="border-b border-line">
                        <th scope="col" class="py-2.5 pr-4 text-[11px] font-medium text-muted">Pesanan</th>
                        <th scope="col" class="hidden py-2.5 pr-4 text-[11px] font-medium text-muted md:table-cell">Pelanggan</th>
                        <th scope="col" class="hidden py-2.5 pr-4 text-[11px] font-medium text-muted lg:table-cell">Layanan</th>
                        <th scope="col" class="py-2.5 pr-4 text-right text-[11px] font-medium text-muted">Total</th>
                        <th scope="col" class="py-2.5 pr-4 text-[11px] font-medium text-muted">Status</th>
                        <th scope="col" class="hidden py-2.5 pr-4 text-right text-[11px] font-medium text-muted md:table-cell">Pembayaran</th>
                        <th scope="col" class="py-2.5 text-right text-[11px] font-medium text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-b border-line/70 align-top transition-colors last:border-0 hover:bg-wash/60">
                            <td class="whitespace-nowrap py-3.5 pr-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-[13px] font-medium text-ink tabular-nums">{{ $order->order_number }}</span>
                                    @if ($order->isOverdue())
                                        <x-status tone="rose">Terlambat</x-status>
                                    @endif
                                </div>
                                <p class="mt-1 text-[11px] text-muted">Masuk {{ $order->received_at?->format('d/m/Y H:i') }}</p>
                                <p class="mt-1 text-xs font-medium text-ink-soft md:hidden">{{ $order->customer?->name ?? '-' }}</p>
                            </td>

                            <td class="hidden py-3.5 pr-4 md:table-cell">
                                <p class="text-[13px] font-medium text-ink">{{ $order->customer?->name ?? '-' }}</p>
                                <p class="mt-0.5 text-[11px] text-muted">{{ $order->customer?->phone ?? 'Tanpa nomor telepon' }}</p>
                                @if ($order->notes)
                                    <p class="mt-1 max-w-[220px] truncate text-[11px] text-muted" title="{{ $order->notes }}">{{ $order->notes }}</p>
                                @endif
                            </td>

                            <td class="hidden py-3.5 pr-4 lg:table-cell">
                                @forelse ($order->items->take(3) as $item)
                                    <div class="{{ $loop->first ? '' : 'mt-2' }}">
                                        <p class="text-xs font-medium text-ink">{{ $item->service_name }}</p>
                                        <p class="mt-0.5 text-[11px] text-muted">
                                            {{ $item->formattedQuantity() }} &middot; {{ $item->formattedUnitPrice() }} / {{ $item->unitLabel() }}
                                        </p>
                                    </div>
                                @empty
                                    <p class="text-xs text-muted">Belum ada item</p>
                                @endforelse

                                @if ($order->items->count() > 3)
                                    <p class="mt-2 text-[11px] text-muted">+{{ $order->items->count() - 3 }} item lainnya</p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap py-3.5 pr-4 text-right align-top">
                                <p class="text-[13px] font-medium text-ink tabular-nums">{{ $order->formattedTotal() }}</p>
                                @if ($order->remainingAmount() > 0)
                                    <p class="mt-0.5 text-[11px] font-medium text-rose-600 tabular-nums">Sisa {{ $order->formattedRemaining() }}</p>
                                @endif
                                <p class="mt-1 text-[11px] md:hidden">
                                    <x-payment-status :status="$order->payment_status" />
                                </p>
                            </td>

                            <td class="whitespace-nowrap py-3.5 pr-4 align-top">
                                <x-order-status :status="$order->status" />
                                @if ($order->status === OrderStatus::Completed && $order->completed_at)
                                    <p class="mt-1 text-[11px] text-muted">Selesai {{ $order->completed_at->format('d/m H:i') }}</p>
                                @elseif ($order->status === OrderStatus::Cancelled)
                                    <p class="mt-1 max-w-[220px] whitespace-normal text-[11px] leading-relaxed text-muted">
                                        <span class="font-medium text-rose-700">Dibatalkan{{ $order->cancelled_at ? ' '.$order->cancelled_at->format('d/m H:i') : '' }}</span>
                                        @if ($order->cancellation_reason)
                                            <span class="mt-0.5 line-clamp-2 block break-words" title="{{ $order->cancellation_reason }}">{{ $order->cancellation_reason }}</span>
                                        @endif
                                    </p>
                                @elseif ($order->status->isInProgress() && $order->estimated_completed_at)
                                    <p class="mt-1 text-[11px] text-muted">Est. {{ $order->estimated_completed_at->format('d/m H:i') }}</p>
                                @endif
                            </td>

                            <td class="hidden whitespace-nowrap py-3.5 pr-4 text-right align-top md:table-cell">
                                <x-payment-status :status="$order->payment_status" />
                            </td>

                            <td class="py-3.5 text-right align-top">
                                <x-order-status-actions :order="$order" class="justify-end" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16">
                                @if (collect($filters)->filter()->isNotEmpty())
                                    <x-empty-state
                                        title="Tidak ada pesanan yang cocok"
                                        description="Coba ubah kata kunci atau filter yang digunakan."
                                        :action-href="route('admin.orders.index')"
                                        action-label="Hapus filter"
                                    />
                                @else
                                    <x-empty-state
                                        title="Belum ada pesanan"
                                        description="Pesanan yang masuk akan tampil di halaman ini."
                                    />
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <ul class="divide-y divide-line border-y border-line md:hidden">
            @forelse ($orders as $order)
                <li class="py-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-[13px] font-medium text-ink tabular-nums">{{ $order->order_number }}</p>
                                @if ($order->isOverdue())
                                    <x-status tone="rose">Terlambat</x-status>
                                @endif
                            </div>
                            <p class="mt-1 text-[11px] text-muted">Masuk {{ $order->received_at?->format('d/m/Y H:i') }}</p>
                            <p class="mt-2 text-[13px] font-medium text-ink">{{ $order->customer?->name ?? '-' }}</p>
                            <p class="text-[11px] text-muted">{{ $order->customer?->phone ?? 'Tanpa nomor telepon' }}</p>
                            @if ($order->notes)
                                <p class="mt-1 line-clamp-2 text-[11px] text-muted">{{ $order->notes }}</p>
                            @endif
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-[13px] font-medium text-ink tabular-nums">{{ $order->formattedTotal() }}</p>
                            @if ($order->remainingAmount() > 0)
                                <p class="mt-0.5 text-[11px] font-medium text-rose-600 tabular-nums">Sisa {{ $order->formattedRemaining() }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5">
                        <x-order-status :status="$order->status" />
                        <x-payment-status :status="$order->payment_status" />
                        @if ($order->status === OrderStatus::Completed && $order->completed_at)
                            <span class="text-[11px] text-muted">Selesai {{ $order->completed_at->format('d/m H:i') }}</span>
                        @elseif ($order->status->isInProgress() && $order->estimated_completed_at)
                            <span class="text-[11px] text-muted">Est. {{ $order->estimated_completed_at->format('d/m H:i') }}</span>
                        @endif
                    </div>

                    @if ($order->status === OrderStatus::Cancelled)
                        <div class="mt-1.5 text-[11px] leading-relaxed text-muted">
                            <span class="font-medium text-rose-700">Dibatalkan{{ $order->cancelled_at ? ' '.$order->cancelled_at->format('d/m H:i') : '' }}</span>
                            @if ($order->cancellation_reason)
                                <span class="block break-words">{{ $order->cancellation_reason }}</span>
                            @endif
                        </div>
                    @endif

                    <x-order-status-actions :order="$order" class="mt-3" />

                    @if ($order->items->isNotEmpty())
                        <div class="mt-2.5 space-y-1 border-t border-line/70 pt-2.5">
                            @foreach ($order->items->take(2) as $item)
                                <p class="text-[11px] text-muted">
                                    <span class="font-medium text-ink-soft">{{ $item->service_name }}</span>
                                    &middot; {{ $item->formattedQuantity() }}
                                </p>
                            @endforeach
                            @if ($order->items->count() > 2)
                                <p class="text-[11px] text-muted">+{{ $order->items->count() - 2 }} item lainnya</p>
                            @endif
                        </div>
                    @endif
                </li>
            @empty
                <li class="py-14">
                    @if (collect($filters)->filter()->isNotEmpty())
                        <x-empty-state
                            title="Tidak ada pesanan yang cocok"
                            description="Coba ubah kata kunci atau filter yang digunakan."
                            :action-href="route('admin.orders.index')"
                            action-label="Hapus filter"
                        />
                    @else
                        <x-empty-state
                            title="Belum ada pesanan"
                            description="Pesanan yang masuk akan tampil di halaman ini."
                        />
                    @endif
                </li>
            @endforelse
        </ul>

        <x-pagination :paginator="$orders" label="pesanan" />
    </section>
@endsection
