@props(['service'])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-3 text-[11px] font-medium max-md:gap-1']) }}>
    <a href="{{ route('admin.services.edit', $service) }}"
       class="rounded-sm text-ink-soft transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 max-md:inline-flex max-md:min-h-11 max-md:items-center max-md:px-3">
        Edit
    </a>

    <form method="POST" action="{{ route('admin.services.toggle-status', $service) }}">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="cursor-pointer rounded-sm text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 max-md:inline-flex max-md:min-h-11 max-md:items-center max-md:px-3">
            {{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
        </button>
    </form>

    <form
        method="POST"
        action="{{ route('admin.services.destroy', $service) }}"
        onsubmit="return confirm('Hapus layanan ini? Tindakan ini tidak bisa dibatalkan.')"
    >
        @csrf
        @method('DELETE')
        <button type="submit"
                class="cursor-pointer rounded-sm text-muted transition hover:text-rose-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30 max-md:inline-flex max-md:min-h-11 max-md:items-center max-md:px-3">
            Hapus
        </button>
    </form>
</div>
