@props(['paginator', 'label' => 'data'])

@if ($paginator->hasPages())
    <nav {{ $attributes->merge(['class' => 'flex flex-col gap-3 border-t border-line py-4 sm:flex-row sm:items-center sm:justify-between']) }} aria-label="Navigasi halaman">
        <p class="text-[11px] text-muted">
            Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }}
            dari {{ number_format($paginator->total(), 0, ',', '.') }} {{ $label }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="flex h-11 w-11 items-center justify-center rounded-md border border-line text-muted/40" aria-disabled="true">
                    <span class="sr-only">Halaman sebelumnya</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m14 6-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="flex h-11 w-11 items-center justify-center rounded-md border border-line text-ink-soft transition hover:bg-wash">
                    <span class="sr-only">Halaman sebelumnya</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m14 6-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            @endif

            @foreach ($paginator->linkCollection()->slice(1, -1) as $link)
                @if ($link['url'] === null)
                    <span class="flex h-11 min-w-11 items-center justify-center px-1 text-[11px] text-muted">{{ $link['label'] }}</span>
                @elseif ($link['active'])
                    <span aria-current="page"
                          class="flex h-11 min-w-11 items-center justify-center rounded-md bg-ink px-2 text-[11px] font-medium text-paper tabular-nums">
                        {{ $link['label'] }}
                    </span>
                @else
                    <a href="{{ $link['url'] }}"
                       class="flex h-11 min-w-11 items-center justify-center rounded-md border border-line px-2 text-[11px] font-medium text-ink-soft tabular-nums transition hover:bg-wash">
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="flex h-11 w-11 items-center justify-center rounded-md border border-line text-ink-soft transition hover:bg-wash">
                    <span class="sr-only">Halaman berikutnya</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m10 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            @else
                <span class="flex h-11 w-11 items-center justify-center rounded-md border border-line text-muted/40" aria-disabled="true">
                    <span class="sr-only">Halaman berikutnya</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="m10 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
