@props(['status'])

@use('App\Enums\OrderStatus')

@php
    $tone = match ($status) {
        OrderStatus::Received => 'slate',
        OrderStatus::Washing => 'sky',
        OrderStatus::Drying => 'amber',
        OrderStatus::Ironing => 'violet',
        OrderStatus::Ready => 'emerald',
        OrderStatus::Completed => 'teal',
        OrderStatus::Cancelled => 'rose',
    };
@endphp

<x-status :tone="$tone">{{ $status->label() }}</x-status>
