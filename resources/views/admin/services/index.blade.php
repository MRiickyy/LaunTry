@extends('layouts.admin')

@section('title', 'Master Layanan')
@section('page-title', 'Master Layanan')

@section('page-actions')
    <a href="{{ route('admin.services.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-600/30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke-linecap="round" />
        </svg>
        Tambah Layanan
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Layanan</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['total'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 11V5a1 1 0 0 1 1-1h6l9 9-7 7-9-9Z" stroke-linejoin="round" />
                            <circle cx="8.5" cy="8.5" r="1.25" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">Seluruh layanan yang terdaftar</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Layanan Aktif</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['active'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.25" />
                            <path d="m8.5 12.25 2.25 2.25 4.75-5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">Tersedia saat input pesanan</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Layanan Nonaktif</p>
                        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['inactive'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.25" />
                            <path d="M9.5 9.5v5M14.5 9.5v5" stroke-linecap="round" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">Disembunyikan dari daftar pilihan</p>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-end">
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-slate-700">Cari Layanan</label>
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
                            placeholder="Kode atau nama layanan"
                            class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-3.5 pl-9 text-sm text-slate-900 placeholder:text-slate-400 focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="lg:w-56">
                    <label for="category" class="block text-sm font-medium text-slate-700">Kategori</label>
                    <select
                        id="category"
                        name="category"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 focus:outline-none"
                    >
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected($filters['category'] === $category->value)>{{ $category->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:w-44">
                    <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-600 focus:ring-2 focus:ring-sky-600/20 focus:outline-none"
                    >
                        <option value="">Semua status</option>
                        <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                        <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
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
                        href="{{ route('admin.services.index') }}"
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
                    <h2 class="text-base font-semibold text-slate-900">Daftar Layanan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Menampilkan {{ number_format($services->total(), 0, ',', '.') }} layanan</p>
                </div>
                @if (collect($filters)->filter()->isNotEmpty())
                    <span class="inline-flex items-center rounded-full bg-sky-50 px-2.5 py-1 text-xs font-medium text-sky-700">Filter aktif</span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[960px] divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Layanan</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Harga</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Estimasi</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Min. Order</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($services as $service)
                            <tr class="align-top transition hover:bg-slate-50/80">
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-semibold text-slate-900">{{ $service->name }}</p>
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-medium tracking-wide text-slate-500">{{ $service->code }}</span>
                                    </div>
                                    @if ($service->description)
                                        <p class="mt-1 max-w-72 truncate text-xs text-slate-500" title="{{ $service->description }}">{{ $service->description }}</p>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">{{ $service->category->label() }}</span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <p class="font-semibold text-slate-900">{{ $service->formattedPrice() }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">per {{ $service->unit->shortLabel() }}</p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $service->formattedDuration() }}</td>

                                <td class="whitespace-nowrap px-5 py-4 text-right text-slate-700">
                                    {{ $service->formattedMinQuantity() }} {{ $service->unit->shortLabel() }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $service->is_active ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $service->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="text-xs font-semibold text-sky-700 hover:text-sky-800">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.services.toggle-status', $service) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="cursor-pointer text-xs font-semibold {{ $service->is_active ? 'text-amber-700 hover:text-amber-800' : 'text-emerald-700 hover:text-emerald-800' }}"
                                            >
                                                {{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.services.destroy', $service) }}"
                                            onsubmit="return confirm('Hapus layanan ini? Tindakan ini tidak bisa dibatalkan.')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer text-xs font-semibold text-rose-600 hover:text-rose-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M4 11V5a1 1 0 0 1 1-1h6l9 9-7 7-9-9Z" stroke-linejoin="round" />
                                                <circle cx="8.5" cy="8.5" r="1.25" />
                                            </svg>
                                        </span>
                                        <p class="mt-4 text-sm font-medium text-slate-900">
                                            {{ collect($filters)->filter()->isNotEmpty() ? 'Tidak ada layanan yang cocok' : 'Belum ada layanan' }}
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ collect($filters)->filter()->isNotEmpty() ? 'Coba ubah kata kunci atau filter yang digunakan.' : 'Tambahkan layanan pertama agar bisa dipakai pada pesanan.' }}
                                        </p>
                                        @if (collect($filters)->filter()->isNotEmpty())
                                            <a href="{{ route('admin.services.index') }}" class="mt-4 inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                                Hapus filter
                                            </a>
                                        @else
                                            <a href="{{ route('admin.services.create') }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-sky-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                                                Tambah Layanan
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($services->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $services->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
