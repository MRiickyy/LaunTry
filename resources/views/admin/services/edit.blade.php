@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')
@section('page-description', 'Perbarui detail layanan tanpa mengubah riwayat pesanan yang sudah ada.')

@section('page-actions')
    <a href="{{ route('admin.services.index') }}"
       class="inline-flex min-h-11 items-center gap-2 rounded-md border border-line-strong bg-paper px-3.5 py-2 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M19 12H5m0 0 6-6m-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Kembali
    </a>
@endsection

@section('content')
    <div class="max-w-5xl">
        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf
            @method('PUT')

            @include('admin.services._form', [
                'service' => $service,
                'categories' => $categories,
                'units' => $units,
            ])
        </form>
    </div>
@endsection
