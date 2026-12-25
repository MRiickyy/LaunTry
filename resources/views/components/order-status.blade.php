@props(['status'])

@use('App\Enums\OrderStatus')

<x-status :tone="$status->tone()">{{ $status->label() }}</x-status>
