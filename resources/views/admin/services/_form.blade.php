@php
    $isEdit = $service->exists;
    $selectedCategory = old('category', $service->category?->value);
    $selectedUnit = old('unit', $service->unit?->value);

    $inputClasses = fn (string $field): string => 'block h-11 w-full rounded-md border bg-paper px-3 text-[13px] text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 '
        . ($errors->has($field)
            ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20'
            : 'border-line-strong focus:border-brand focus:ring-brand/20');
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Informasi layanan</h2>
                <p class="mt-1 text-[13px] text-muted">Detail yang tampil saat memilih layanan pada pesanan.</p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="code" class="block text-xs font-medium text-ink-soft">
                        Kode layanan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="code"
                        name="code"
                        type="text"
                        value="{{ old('code', $service->code) }}"
                        required
                        maxlength="30"
                        autocomplete="off"
                        placeholder="CKS-REG"
                        @if (! $isEdit) autofocus @endif
                        class="{{ $inputClasses('code') }} mt-1.5 uppercase"
                    >
                    <p class="mt-1.5 text-[11px] text-muted">Huruf, angka, tanda hubung, dan garis bawah. Maks. 30 karakter.</p>
                    @error('code')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-xs font-medium text-ink-soft">
                        Nama layanan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $service->name) }}"
                        required
                        maxlength="120"
                        placeholder="Cuci Kering Setrika Reguler"
                        class="{{ $inputClasses('name') }} mt-1.5"
                    >
                    <p class="mt-1.5 text-[11px] text-muted">Nama yang muncul di nota dan daftar pesanan.</p>
                    @error('name')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-xs font-medium text-ink-soft">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select id="category" name="category" required class="{{ $inputClasses('category') }} mt-1.5">
                        <option value="" disabled @selected($selectedCategory === null)>Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected($selectedCategory === $category->value)>
                                {{ $category->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unit" class="block text-xs font-medium text-ink-soft">
                        Satuan <span class="text-rose-500">*</span>
                    </label>
                    <select id="unit" name="unit" required class="{{ $inputClasses('unit') }} mt-1.5">
                        <option value="" disabled @selected($selectedUnit === null)>Pilih satuan</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->value }}" @selected($selectedUnit === $unit->value)>
                                {{ $unit->label() }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-[11px] text-muted">Dipakai untuk menghitung total: harga &times; jumlah.</p>
                    @error('unit')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-medium text-ink-soft">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        maxlength="500"
                        placeholder="Penjelasan singkat mengenai layanan ini (opsional)."
                        class="{{ $inputClasses('description') }} mt-1.5 h-auto resize-y py-2.5"
                    >{{ old('description', $service->description) }}</textarea>
                    <p class="mt-1.5 text-[11px] text-muted">Opsional, maks. 500 karakter.</p>
                    @error('description')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Harga & estimasi</h2>
                <p class="mt-1 text-[13px] text-muted">Perhitungan dasar saat pesanan dibuat.</p>
            </div>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="price" class="block text-xs font-medium text-ink-soft">
                        Harga per satuan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[13px] text-muted">Rp</span>
                        <input
                            id="price"
                            name="price"
                            type="number"
                            inputmode="numeric"
                            value="{{ old('price', $service->price) }}"
                            required
                            min="0"
                            max="100000000"
                            step="1"
                            placeholder="7000"
                            class="{{ $inputClasses('price') }} pl-9 tabular-nums"
                        >
                    </div>
                    <p class="mt-1.5 text-[11px] text-muted">Tanpa titik atau koma. Contoh: 7000.</p>
                    @error('price')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="estimated_hours" class="block text-xs font-medium text-ink-soft">
                        Estimasi durasi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative mt-1.5">
                        <input
                            id="estimated_hours"
                            name="estimated_hours"
                            type="number"
                            inputmode="numeric"
                            value="{{ old('estimated_hours', $service->estimated_hours) }}"
                            required
                            min="1"
                            max="720"
                            step="1"
                            placeholder="24"
                            class="{{ $inputClasses('estimated_hours') }} pr-12 tabular-nums"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs text-muted">jam</span>
                    </div>
                    <p class="mt-1.5 text-[11px] text-muted">24 jam = 1 hari, 48 jam = 2 hari. Maks. 720 jam.</p>
                    @error('estimated_hours')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_quantity" class="block text-xs font-medium text-ink-soft">
                        Minimal order <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="min_quantity"
                        name="min_quantity"
                        type="number"
                        inputmode="decimal"
                        value="{{ old('min_quantity', $service->min_quantity) }}"
                        required
                        min="0.1"
                        max="1000"
                        step="0.1"
                        placeholder="2"
                        class="{{ $inputClasses('min_quantity') }} mt-1.5 tabular-nums"
                    >
                    <p class="mt-1.5 text-[11px] text-muted">Berat atau jumlah minimum untuk layanan ini.</p>
                    @error('min_quantity')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
            <h2 class="text-[15px] font-semibold text-ink">Status</h2>

            <label for="is_active" class="mt-4 flex cursor-pointer items-start gap-3 rounded-md border border-line p-3.5 transition hover:bg-wash">
                <input type="hidden" name="is_active" value="0">
                <input
                    id="is_active"
                    name="is_active"
                    type="checkbox"
                    value="1"
                    @checked(old('is_active', $service->is_active))
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-line-strong text-brand accent-brand focus:ring-brand/30"
                >
                <span>
                    <span class="block text-[13px] font-medium text-ink">Layanan aktif</span>
                    <span class="mt-0.5 block text-[11px] text-muted">Layanan nonaktif tidak ditampilkan saat input pesanan.</span>
                </span>
            </label>
        </section>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-end">
    <a
        href="{{ route('admin.services.index') }}"
        class="inline-flex h-11 items-center justify-center rounded-md border border-line-strong bg-paper px-4 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30"
    >
        Batal
    </a>
    <button
        type="submit"
        class="inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-md bg-brand px-4 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        {{ $isEdit ? 'Perbarui Layanan' : 'Simpan Layanan' }}
    </button>
</div>
