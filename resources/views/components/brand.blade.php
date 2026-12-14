@props(['light' => false])

<a href="{{ route('admin.dashboard') }}" {{ $attributes->merge(['class' => 'inline-flex min-h-11 items-center gap-2.5']) }}>
    <span @class([
        'flex h-9 w-9 items-center justify-center rounded-lg',
        'bg-paper text-brand-deep' => $light,
        'bg-brand text-paper' => ! $light,
    ])>
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="4" y="3" width="16" height="18" rx="3" />
            <circle cx="12" cy="13" r="4.5" />
            <path d="M8 6.5h2M14 6.5h2" stroke-linecap="round" />
        </svg>
    </span>
    <span @class([
        'text-[15px] font-semibold tracking-tight',
        'text-paper' => $light,
        'text-ink' => ! $light,
    ])>{{ config('app.name', 'LaunTry') }}</span>
</a>
