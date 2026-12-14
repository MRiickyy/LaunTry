@props(['label', 'value', 'note' => null])

<div {{ $attributes->merge(['class' => 'bg-paper px-5 py-4']) }}>
    <dt class="text-xs font-medium text-muted">{{ $label }}</dt>
    <dd class="mt-1.5 text-[22px] font-semibold leading-none tracking-tight text-ink tabular-nums">{{ $value }}</dd>
    @if ($note)
        <p class="mt-1.5 text-xs text-muted">{{ $note }}</p>
    @endif
</div>
