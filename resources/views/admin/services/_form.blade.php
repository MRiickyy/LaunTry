@php
    $isEdit = $service->exists;
    $selectedCategory = old('category', $service->category?->value);
    $selectedUnit = old('unit', $service->unit?->value);

    $inputClasses = fn (string $field): string => 'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 '
        . ($errors->has($field)
            ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20'
            : 'border-slate-300 focus:border-sky-600 focus:ring-sky-600/20');
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Informasi Layanan</h2>
                <p class="mt-1 text-sm text-slate-500">Detail yang tampil saat memilih layanan pada pesanan.</p>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="code" class="block text-sm font-medium text-slate-700">
                        Kode Layanan <span class="text-rose-500">*</span>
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
                    <p class="mt-1.5 text-xs text-slate-500">Huruf, angka, tanda hubung, dan garis bawah. Maks. 30 karakter.</p>
                    @error('code')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">
                        Nama Layanan <span class="text-rose-500">*</span>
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
                    <p class="mt-1.5 text-xs text-slate-500">Nama yang muncul di nota dan daftar pesanan.</p>
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">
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
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unit" class="block text-sm font-medium text-slate-700">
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
                    <p class="mt-1.5 text-xs text-slate-500">Dipakai untuk menghitung total: harga &times; jumlah.</p>
                    @error('unit')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        maxlength="500"
                        placeholder="Penjelasan singkat mengenai layanan ini (opsional)."
                        class="{{ $inputClasses('description') }} mt-1.5 resize-y"
                    >{{ old('description', $service->description) }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-500">Opsional, maks. 500 karakter.</p>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Harga & Estimasi</h2>
                <p class="mt-1 text-sm text-slate-500">Perhitungan dasar saat pesanan dibuat.</p>
            </div>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="price" class="block text-sm font-medium text-slate-700">
                        Harga per Satuan (Rp) <span class="text-rose-500">*</span>
                    </label>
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
                        class="{{ $inputClasses('price') }} mt-1.5"
                    >
                    <p class="mt-1.5 text-xs text-slate-500">Tanpa titik atau koma. Contoh: 7000.</p>
                    @error('price')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="estimated_hours" class="block text-sm font-medium text-slate-700">
                        Estimasi Durasi (jam) <span class="text-rose-500">*</span>
                    </label>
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
                        class="{{ $inputClasses('estimated_hours') }} mt-1.5"
                    >
                    <p class="mt-1.5 text-xs text-slate-500">24 jam = 1 hari, 48 jam = 2 hari. Maks. 720 jam.</p>
                    @error('estimated_hours')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_quantity" class="block text-sm font-medium text-slate-700">
                        Minimal Order <span class="text-rose-500">*</span>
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
                        class="{{ $inputClasses('min_quantity') }} mt-1.5"
                    >
                    <p class="mt-1.5 text-xs text-slate-500">Berat atau jumlah minimum untuk layanan ini.</p>
                    @error('min_quantity')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-semibold text-slate-900">Status</h2>

            <label for="is_active" class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50">
                <input type="hidden" name="is_active" value="0">
                <input
                    id="is_active"
                    name="is_active"
                    type="checkbox"
                    value="1"
                    @checked(old('is_active', $service->is_active))
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-sky-600 focus:ring-sky-600"
                >
                <span>
                    <span class="block text-sm font-medium text-slate-900">Layanan aktif</span>
                    <span class="mt-0.5 block text-xs text-slate-500">Layanan nonaktif tidak ditampilkan saat input pesanan.</span>
                </span>
            </label>
        </section>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
    <a
        href="{{ route('admin.services.index') }}"
        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
    >
        Batal
    </a>
    <button
        type="submit"
        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-600/30"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        {{ $isEdit ? 'Perbarui Layanan' : 'Simpan Layanan' }}
    </button>
</div>
