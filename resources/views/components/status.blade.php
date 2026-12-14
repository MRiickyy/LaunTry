@props(['tone' => 'slate'])

@php
    $tones = [
        'slate' => ['text-stone-600', 'bg-stone-400'],
        'sky' => ['text-sky-700', 'bg-sky-500'],
        'amber' => ['text-amber-700', 'bg-amber-500'],
        'violet' => ['text-violet-700', 'bg-violet-500'],
        'teal' => ['text-teal-700', 'bg-teal-500'],
        'emerald' => ['text-emerald-700', 'bg-emerald-500'],
        'rose' => ['text-rose-600', 'bg-rose-500'],
    ];

    [$text, $dot] = $tones[$tone] ?? $tones['slate'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-xs font-medium '.$text]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dot }}"></span>
    {{ $slot }}
</span>
