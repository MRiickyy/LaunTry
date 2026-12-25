@props(['service'])

@php
    $toggleTitle = $service->is_active ? 'Nonaktifkan layanan?' : 'Aktifkan layanan?';
    $toggleMessage = $service->is_active
        ? "Layanan {$service->name} tidak akan tampil sebagai pilihan saat membuat pesanan baru."
        : "Layanan {$service->name} akan tampil kembali sebagai pilihan saat membuat pesanan baru.";
    $toggleAction = $service->is_active ? 'Nonaktifkan' : 'Aktifkan';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-3 text-[11px] font-medium max-md:gap-1']) }}>
    <a href="{{ route('admin.services.edit', $service) }}"
       class="rounded-sm text-ink-soft transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 max-md:inline-flex max-md:min-h-11 max-md:items-center max-md:px-3">
        Edit
    </a>

    <form method="POST"
          action="{{ route('admin.services.toggle-status', $service) }}"
          data-confirm-title="{{ $toggleTitle }}"
          data-confirm-message="{{ $toggleMessage }}"
          data-confirm-action="{{ $toggleAction }}"
          data-confirm-tone="{{ $service->is_active ? 'danger' : 'primary' }}">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="cursor-pointer rounded-sm text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 max-md:inline-flex max-md:min-h-11 max-md:items-center max-md:px-3">
            {{ $toggleAction }}
        </button>
    </form>

    <form method="POST"
          action="{{ route('admin.services.destroy', $service) }}"
          data-confirm-title="Hapus layanan?"
          data-confirm-message="Layanan {{ $service->name }} akan dihapus permanen dan tidak bisa dikembalikan."
          data-confirm-action="Hapus layanan"
          data-confirm-tone="danger">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="cursor-pointer rounded-sm text-muted transition hover:text-rose-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30 max-md:inline-flex max-md:min-h-11 max-md:items-center max-md:px-3">
            Hapus
        </button>
    </form>
</div>
