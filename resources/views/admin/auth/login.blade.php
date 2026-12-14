@extends('layouts.guest')

@section('title', 'Masuk Admin')

@section('content')
    <div class="mb-7">
        <h1 class="text-[24px] font-semibold leading-tight tracking-[-0.025em] text-ink">Masuk ke Panel Admin</h1>
        <p class="mt-2 text-[13px] leading-relaxed text-muted">Gunakan akun admin aktif untuk mengelola operasional laundry.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50/70 px-3.5 py-2.5 text-[13px] text-emerald-800" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-md border border-rose-200 bg-rose-50/70 px-3.5 py-2.5 text-[13px] text-rose-800" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5" novalidate>
        @csrf

        <div>
            <label for="email" class="block text-xs font-medium text-ink-soft">Email admin</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="admin@launtry.test"
                class="mt-1.5 block h-11 w-full rounded-md border bg-paper px-3 text-[13px] text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-line-strong focus:border-brand focus:ring-brand/20' }}"
            >
            @error('email')
                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-medium text-ink-soft">Kata sandi</label>
            <div class="relative mt-1.5">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="block h-11 w-full rounded-md border bg-paper py-2 pl-3 pr-16 text-[13px] text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-line-strong focus:border-brand focus:ring-brand/20' }}"
                >
                <button
                    type="button"
                    id="toggle-password"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-[11px] font-medium text-muted transition hover:text-ink"
                    aria-controls="password"
                    aria-pressed="false"
                >
                    Lihat
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember" class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-[13px] text-ink-soft">
            <input
                id="remember"
                name="remember"
                type="checkbox"
                value="1"
                @checked(old('remember'))
                class="h-4 w-4 rounded border-line-strong text-brand accent-brand focus:ring-brand/30"
            >
            <span>Ingat saya</span>
        </label>

        <button
            type="submit"
            class="flex h-11 w-full cursor-pointer items-center justify-center rounded-md bg-brand px-4 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30"
        >
            Masuk
        </button>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');

            if (!passwordInput || !toggleButton) {
                return;
            }

            toggleButton.addEventListener('click', () => {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleButton.textContent = isHidden ? 'Sembunyi' : 'Lihat';
                toggleButton.setAttribute('aria-pressed', String(isHidden));
            });
        });
    </script>
@endpush
