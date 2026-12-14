@props([
    'title',
    'description',
    'actionHref' => null,
    'actionLabel' => null,
    'actionVariant' => 'outline',
])

<div {{ $attributes->merge(['class' => 'mx-auto flex max-w-sm flex-col items-center text-center']) }}>
    <span class="flex h-10 w-10 items-center justify-center rounded-full border border-line text-muted">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path d="M4 8.5 12 4l8 4.5v9L12 22l-8-4.5v-9Z" stroke-linejoin="round" />
            <path d="M4 8.5 12 13l8-4.5M12 13v9" stroke-linejoin="round" />
        </svg>
    </span>
    <p class="mt-4 text-sm font-medium text-ink">{{ $title }}</p>
    <p class="mt-1 text-[13px] leading-relaxed text-muted">{{ $description }}</p>

    @if ($actionHref && $actionLabel)
        <a href="{{ $actionHref }}"
           @class([
               'mt-4 inline-flex min-h-11 items-center justify-center rounded-md px-4 py-2 text-[13px] font-medium transition',
               'bg-brand text-paper hover:bg-brand-deep' => $actionVariant === 'primary',
               'border border-line-strong bg-paper text-ink hover:bg-wash' => $actionVariant !== 'primary',
           ])>
            {{ $actionLabel }}
        </a>
    @endif
</div>
