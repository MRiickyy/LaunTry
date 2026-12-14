@extends('layouts.admin')

@section('title', 'Master Layanan')
@section('page-title', 'Master Layanan')
@section('page-description', 'Atur harga, satuan, dan durasi layanan yang tampil saat pesanan dibuat.')

@section('page-actions')
    <a href="{{ route('admin.services.create') }}"
       class="inline-flex min-h-11 items-center gap-2 rounded-md bg-brand px-3.5 py-2 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke-linecap="round" />
        </svg>
        Tambah Layanan
    </a>
@endsection

@section('content')
    <dl class="grid grid-cols-3 gap-px border-y border-line bg-line">
        <x-metric label="Total layanan" :value="number_format($summary['total'], 0, ',', '.')" note="Terdaftar" />
        <x-metric label="Layanan aktif" :value="number_format($summary['active'], 0, ',', '.')" note="Tampil saat pesanan" />
        <x-metric label="Nonaktif" :value="number_format($summary['inactive'], 0, ',', '.')" note="Disembunyikan" />
    </dl>

    <section class="mt-8">
        <form method="GET" action="{{ route('admin.services.index') }}"
              class="grid gap-3 border-b border-line pb-5 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_170px_150px_auto] lg:items-end">
            <div>
                <label for="search" class="block text-[11px] font-medium text-muted">Cari layanan</label>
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
                        placeholder="Kode atau nama layanan"
                        class="block h-11 w-full rounded-md border border-line-strong bg-paper py-2 pl-9 pr-3 text-[13px] text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    >
                </div>
            </div>

            <div>
                <label for="category" class="block text-[11px] font-medium text-muted">Kategori</label>
                <select
                    id="category"
                    name="category"
                    class="mt-1.5 block h-11 w-full rounded-md border border-line-strong bg-paper px-3 text-[13px] text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected($filters['category'] === $category->value)>{{ $category->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-[11px] font-medium text-muted">Status</label>
                <select
                    id="status"
                    name="status"
                    class="mt-1.5 block h-11 w-full rounded-md border border-line-strong bg-paper px-3 text-[13px] text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                >
                    <option value="">Semua status</option>
                    <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                <button type="submit"
                        class="inline-flex h-11 flex-1 cursor-pointer items-center justify-center rounded-md bg-ink px-4 text-[13px] font-medium text-paper transition hover:bg-ink-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 lg:flex-none">
                    Terapkan
                </button>
                <a href="{{ route('admin.services.index') }}"
                   class="inline-flex h-11 flex-1 items-center justify-center rounded-md border border-line-strong bg-paper px-4 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 lg:flex-none">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="mt-6">
        <div class="flex flex-wrap items-end justify-between gap-3 pb-3">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Daftar layanan</h2>
                <p class="mt-1 text-xs text-muted">Menampilkan {{ number_format($services->total(), 0, ',', '.') }} layanan</p>
            </div>

            @if (collect($filters)->filter()->isNotEmpty())
                <a href="{{ route('admin.services.index') }}" class="inline-flex min-h-11 items-center text-xs font-medium text-muted underline decoration-line-strong underline-offset-4 transition hover:text-ink">
                    Hapus filter
                </a>
            @endif
        </div>

        <div class="hidden overflow-x-auto border-y border-line md:block">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-line">
                        <th scope="col" class="py-2.5 pr-4 text-[11px] font-medium text-muted">Layanan</th>
                        <th scope="col" class="hidden py-2.5 pr-4 text-[11px] font-medium text-muted md:table-cell">Kategori</th>
                        <th scope="col" class="py-2.5 pr-4 text-right text-[11px] font-medium text-muted">Harga</th>
                        <th scope="col" class="hidden py-2.5 pr-4 text-[11px] font-medium text-muted lg:table-cell">Estimasi</th>
                        <th scope="col" class="hidden py-2.5 pr-4 text-right text-[11px] font-medium text-muted xl:table-cell">Min. order</th>
                        <th scope="col" class="py-2.5 pr-4 text-[11px] font-medium text-muted">Status</th>
                        <th scope="col" class="py-2.5 text-right text-[11px] font-medium text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr class="border-b border-line/70 align-top transition-colors last:border-0 hover:bg-wash/60">
                            <td class="py-3.5 pr-4">
                                <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                                    <p class="text-[13px] font-medium text-ink">{{ $service->name }}</p>
                                    <span class="font-mono text-[10px] tracking-wide text-muted">{{ $service->code }}</span>
                                </div>
                                @if ($service->description)
                                    <p class="mt-1 max-w-[300px] truncate text-[11px] text-muted" title="{{ $service->description }}">{{ $service->description }}</p>
                                @endif
                            </td>

                            <td class="hidden whitespace-nowrap py-3.5 pr-4 text-xs text-ink-soft md:table-cell">
                                {{ $service->category->label() }}
                            </td>

                            <td class="whitespace-nowrap py-3.5 pr-4 text-right align-top">
                                <p class="text-[13px] font-medium text-ink tabular-nums">{{ $service->formattedPrice() }}</p>
                                <p class="mt-0.5 text-[11px] text-muted">per {{ $service->unit->shortLabel() }}</p>
                            </td>

                            <td class="hidden whitespace-nowrap py-3.5 pr-4 text-xs text-ink-soft lg:table-cell">{{ $service->formattedDuration() }}</td>

                            <td class="hidden whitespace-nowrap py-3.5 pr-4 text-right text-xs text-ink-soft tabular-nums xl:table-cell">
                                {{ $service->formattedMinQuantity() }} {{ $service->unit->shortLabel() }}
                            </td>

                            <td class="whitespace-nowrap py-3.5 pr-4">
                                <x-status :tone="$service->is_active ? 'emerald' : 'slate'">
                                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-status>
                            </td>

                            <td class="whitespace-nowrap py-3.5">
                                <x-service-actions :service="$service" class="justify-end" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16">
                                @if (collect($filters)->filter()->isNotEmpty())
                                    <x-empty-state
                                        title="Tidak ada layanan yang cocok"
                                        description="Coba ubah kata kunci atau filter yang digunakan."
                                        :action-href="route('admin.services.index')"
                                        action-label="Hapus filter"
                                    />
                                @else
                                    <x-empty-state
                                        title="Belum ada layanan"
                                        description="Tambahkan layanan pertama agar bisa dipakai pada pesanan."
                                        :action-href="route('admin.services.create')"
                                        action-label="Tambah Layanan"
                                        action-variant="primary"
                                    />
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <ul class="divide-y divide-line border-y border-line md:hidden">
            @forelse ($services as $service)
                <li class="py-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                                <p class="text-[13px] font-medium text-ink">{{ $service->name }}</p>
                                <span class="font-mono text-[10px] tracking-wide text-muted">{{ $service->code }}</span>
                            </div>
                            @if ($service->description)
                                <p class="mt-1 line-clamp-2 text-[11px] text-muted">{{ $service->description }}</p>
                            @endif
                            <p class="mt-1.5 text-[11px] text-muted">{{ $service->category->label() }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-[13px] font-medium text-ink tabular-nums">{{ $service->formattedPrice() }}</p>
                            <p class="mt-0.5 text-[11px] text-muted">per {{ $service->unit->shortLabel() }}</p>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <x-status :tone="$service->is_active ? 'emerald' : 'slate'">
                            {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-status>
                        <x-service-actions :service="$service" class="justify-end" />
                    </div>
                </li>
            @empty
                <li class="py-14">
                    @if (collect($filters)->filter()->isNotEmpty())
                        <x-empty-state
                            title="Tidak ada layanan yang cocok"
                            description="Coba ubah kata kunci atau filter yang digunakan."
                            :action-href="route('admin.services.index')"
                            action-label="Hapus filter"
                        />
                    @else
                        <x-empty-state
                            title="Belum ada layanan"
                            description="Tambahkan layanan pertama agar bisa dipakai pada pesanan."
                            :action-href="route('admin.services.create')"
                            action-label="Tambah Layanan"
                            action-variant="primary"
                        />
                    @endif
                </li>
            @endforelse
        </ul>

        <x-pagination :paginator="$services" label="layanan" />
    </section>
@endsection
