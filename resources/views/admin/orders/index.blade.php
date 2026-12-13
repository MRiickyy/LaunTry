@extends('layouts.admin')

@use('App\Enums\OrderStatus')
@use('App\Enums\PaymentStatus')

@section('title', 'Pesanan & Riwayat Pencucian')
@section('page-title', 'Pesanan & Riwayat Pencucian')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Pesanan</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['total'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M8 3.75h6.5L19 8.25v10.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 7 18.75V4.5A.75.75 0 0 1 7.75 3.75Z" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14 3.75v4.5h4.5M10 12h4M10 15.5h4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">{{ $summary['cancelled'] }} pesanan dibatalkan</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Dalam Proses</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['in_progress'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.25" />
                            <path d="M12 7.5V12l3 1.75" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">Sedang dicuci, dikeringkan, atau disetrika</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Siap Diambil</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['ready'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="m8.25 12.5 2.5 2.5 5-5.5" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="12" cy="12" r="8.25" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">Menunggu pelanggan mengambil</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Selesai</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['completed'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M6.75 7.5h10.5v10.75a1.5 1.5 0 0 1-1.5 1.5h-7.5a1.5 1.5 0 0 1-1.5-1.5V7.5Z" stroke-linejoin="round" />
                            <path d="M9 7.5V5.75A1.75 1.75 0 0 1 10.75 4h2.5A1.75 1.75 0 0 1 15 5.75V7.5M9.75 14l1.75 1.75 3.25-3.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">Pesanan telah selesai dan diambil</p>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-end">
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-slate-700">Cari Pesanan</label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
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
                            class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-3.5 pl-9 text-sm text-slate-900 placeholder:text-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="lg:w-44">
                    <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 focus:outline-none"
                    >
                        <option value="">Semua status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:w-44">
                    <label for="payment" class="block text-sm font-medium text-slate-700">Pembayaran</label>
                    <select
                        id="payment"
                        name="payment"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 focus:outline-none"
                    >
                        <option value="">Semua pembayaran</option>
                        @foreach ($paymentStatuses as $paymentStatus)
                            <option value="{{ $paymentStatus->value }}" @selected($filters['payment'] === $paymentStatus->value)>{{ $paymentStatus->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:ring-2 focus:ring-sky-600/30 focus:outline-none lg:flex-none"
                    >
                        Terapkan
                    </button>
                    <a
                        href="{{ route('admin.orders.index') }}"
                        class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 lg:flex-none"
                    >
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Daftar Pesanan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Menampilkan {{ number_format($orders->total(), 0, ',', '.') }} pesanan</p>
                </div>
                @if (collect($filters)->filter()->isNotEmpty())
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-2.5 py-1 text-xs font-medium text-sky-700">Filter aktif</span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[960px] divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pesanan</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pelanggan</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Layanan</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            @php
                                $statusClasses = match ($order->status) {
                                    OrderStatus::Received => 'bg-slate-100 text-slate-700',
                                    OrderStatus::Washing => 'bg-sky-100 text-sky-700',
                                    OrderStatus::Drying => 'bg-amber-100 text-amber-800',
                                    OrderStatus::Ironing => 'bg-violet-100 text-violet-700',
                                    OrderStatus::Ready => 'bg-emerald-100 text-emerald-700',
                                    OrderStatus::Completed => 'bg-teal-100 text-teal-800',
                                    OrderStatus::Cancelled => 'bg-rose-100 text-rose-700',
                                };

                                $paymentClasses = match ($order->payment_status) {
                                    PaymentStatus::Paid => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                    PaymentStatus::PartiallyPaid => 'bg-sky-50 text-sky-700 ring-sky-200',
                                    PaymentStatus::Unpaid => 'bg-amber-50 text-amber-700 ring-amber-200',
                                };

                                $paymentDot = match ($order->payment_status) {
                                    PaymentStatus::Paid => 'bg-emerald-500',
                                    PaymentStatus::PartiallyPaid => 'bg-sky-500',
                                    PaymentStatus::Unpaid => 'bg-amber-500',
                                };
                            @endphp

                            <tr class="align-top transition hover:bg-slate-50/80">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-900">{{ $order->order_number }}</span>
                                        @if ($order->isOverdue())
                                            <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-rose-600">Terlambat</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">Masuk {{ $order->received_at?->format('d/m/Y H:i') }}</p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-900">{{ $order->customer?->name ?? '-' }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $order->customer?->phone ?? 'Tanpa nomor telepon' }}</p>
                                    @if ($order->notes)
                                        <p class="mt-1 max-w-56 truncate text-xs text-slate-400" title="{{ $order->notes }}">{{ $order->notes }}</p>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @forelse ($order->items->take(3) as $item)
                                        <div class="{{ $loop->first ? '' : 'mt-2' }}">
                                            <p class="font-medium text-slate-900">{{ $item->service_name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                {{ $item->formattedQuantity() }} &middot; {{ $item->formattedUnitPrice() }} / {{ $item->unitLabel() }}
                                            </p>
                                        </div>
                                    @empty
                                        <p class="text-sm text-slate-500">Belum ada item</p>
                                    @endforelse

                                    @if ($order->items->count() > 3)
                                        <p class="mt-2 text-xs text-slate-500">+{{ $order->items->count() - 3 }} item lainnya</p>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <p class="font-semibold text-slate-900">{{ $order->formattedTotal() }}</p>
                                    @if ($order->remainingAmount() > 0)
                                        <p class="mt-0.5 text-[11px] font-medium text-rose-600">Sisa {{ $order->formattedRemaining() }}</p>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses }}">{{ $order->status->label() }}</span>
                                    @if ($order->status === OrderStatus::Completed && $order->completed_at)
                                        <p class="mt-1 text-[11px] text-slate-400">Selesai {{ $order->completed_at->format('d/m H:i') }}</p>
                                    @elseif ($order->status->isInProgress() && $order->estimated_completed_at)
                                        <p class="mt-1 text-[11px] text-slate-400">Est. {{ $order->estimated_completed_at->format('d/m H:i') }}</p>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $paymentClasses }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $paymentDot }}"></span>
                                        {{ $order->payment_status->label() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M8 3.75h6.5L19 8.25v10.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 7 18.75V4.5A.75.75 0 0 1 7.75 3.75Z" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M10 12h4M10 15.5h4" stroke-linecap="round" />
                                            </svg>
                                        </span>
                                        <p class="mt-4 text-sm font-medium text-slate-900">
                                            {{ collect($filters)->filter()->isNotEmpty() ? 'Tidak ada pesanan yang cocok' : 'Belum ada pesanan' }}
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ collect($filters)->filter()->isNotEmpty() ? 'Coba ubah kata kunci atau filter yang digunakan.' : 'Pesanan yang masuk akan tampil di halaman ini.' }}
                                        </p>
                                        @if (collect($filters)->filter()->isNotEmpty())
                                            <a href="{{ route('admin.orders.index') }}" class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                                Hapus filter
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
