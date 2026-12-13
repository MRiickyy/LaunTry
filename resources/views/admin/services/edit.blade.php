@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')

@section('page-actions')
    <a href="{{ route('admin.services.index') }}"
       class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M19 12H5m0 0 6-6m-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Kembali
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-5xl">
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
