@props(['status'])

@use('App\Enums\PaymentStatus')

@php
    $tone = match ($status) {
        PaymentStatus::Paid => 'emerald',
        PaymentStatus::PartiallyPaid => 'sky',
        PaymentStatus::Unpaid => 'amber',
    };
@endphp

<x-status :tone="$tone">{{ $status->label() }}</x-status>
