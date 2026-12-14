@extends('layouts.admin')

@section('title', 'Pesanan Baru')
@section('page-title', 'Pesanan Baru')
@section('page-description', 'Catat pesanan baru, item layanan, estimasi selesai, dan pembayaran awal.')

@section('page-actions')
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex min-h-11 items-center gap-2 rounded-md border border-line-strong bg-paper px-3.5 py-2 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M19 12H5m0 0 6-6m-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Kembali
    </a>
@endsection

@section('content')
    @php
        $customerMode = old('customer_mode', 'existing');
        $oldItems = old('items');
        $itemRows = is_array($oldItems) && $oldItems !== [] ? $oldItems : [[]];

        $estimateValue = $estimatedDefault;
        if (old('estimated_completed_at')) {
            try {
                $estimateValue = \Illuminate\Support\Carbon::parse(old('estimated_completed_at'))->format('Y-m-d\TH:i');
            } catch (\Throwable) {
                $estimateValue = $estimatedDefault;
            }
        }

        $inputClasses = fn (string $field): string => 'block h-11 w-full rounded-md border bg-paper px-3 text-[13px] text-ink placeholder:text-muted/70 focus:outline-none focus:ring-2 '
            . ($errors->has($field)
                ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20'
                : 'border-line-strong focus:border-brand focus:ring-brand/20');
    @endphp

    <form method="POST" action="{{ route('admin.orders.store') }}" id="order-form" data-order-form class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            {{-- Pelanggan --}}
            <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
                <div>
                    <h2 class="text-[15px] font-semibold text-ink">Pelanggan</h2>
                    <p class="mt-1 text-[13px] text-muted">Pilih pelanggan yang sudah terdaftar atau catat pelanggan baru.</p>
                </div>

                <div class="mt-5 flex flex-wrap gap-2" role="radiogroup" aria-label="Jenis pelanggan">
                    <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-md border border-line px-3.5 text-[13px] font-medium text-ink-soft transition has-checked:border-brand has-checked:bg-brand/5 has-checked:text-ink">
                        <input type="radio" name="customer_mode" value="existing" data-customer-mode class="h-4 w-4 accent-brand" @checked($customerMode === 'existing')>
                        Pelanggan lama
                    </label>
                    <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-md border border-line px-3.5 text-[13px] font-medium text-ink-soft transition has-checked:border-brand has-checked:bg-brand/5 has-checked:text-ink">
                        <input type="radio" name="customer_mode" value="new" data-customer-mode class="h-4 w-4 accent-brand" @checked($customerMode === 'new')>
                        Pelanggan baru
                    </label>
                </div>

                <div class="mt-5" data-customer-existing @class(['hidden' => $customerMode === 'new'])>
                    <label for="customer_id" class="block text-xs font-medium text-ink-soft">
                        Pelanggan terdaftar <span class="text-rose-500">*</span>
                    </label>
                    <select id="customer_id" name="customer_id" class="{{ $inputClasses('customer_id') }} mt-1.5" @if ($customerMode !== 'new') required @endif>
                        <option value="">Pilih pelanggan</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>
                                {{ $customer->name }} — {{ $customer->phone ?? 'Tanpa telepon' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-[11px] text-muted">Nama dan telepon mengikuti data pelanggan yang terdaftar.</p>
                    @error('customer_id')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div data-customer-new @class(['hidden' => $customerMode !== 'new'])>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="block text-xs font-medium text-ink-soft">
                                Nama pelanggan baru <span class="text-rose-500">*</span>
                            </label>
                            <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" maxlength="100" autocomplete="off" placeholder="Nama pelanggan" class="{{ $inputClasses('customer_name') }} mt-1.5" @if ($customerMode === 'new') required @endif>
                            @error('customer_name')
                                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-medium text-ink-soft">No. HP / WhatsApp</label>
                            <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" maxlength="20" autocomplete="tel" placeholder="08xxxxxxxxxx" class="{{ $inputClasses('customer_phone') }} mt-1.5">
                            <p class="mt-1.5 text-[11px] text-muted">Opsional, untuk konfirmasi dan pengingat pengambilan.</p>
                            @error('customer_phone')
                                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="customer_address" class="block text-xs font-medium text-ink-soft">Alamat</label>
                            <textarea id="customer_address" name="customer_address" rows="2" maxlength="500" placeholder="Alamat pelanggan (opsional)" class="{{ $inputClasses('customer_address') }} mt-1.5 h-auto resize-y py-2.5">{{ old('customer_address') }}</textarea>
                            @error('customer_address')
                                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="customer_notes" class="block text-xs font-medium text-ink-soft">Catatan pelanggan</label>
                            <textarea id="customer_notes" name="customer_notes" rows="2" maxlength="500" placeholder="Preferensi pelanggan (opsional)" class="{{ $inputClasses('customer_notes') }} mt-1.5 h-auto resize-y py-2.5">{{ old('customer_notes') }}</textarea>
                            @error('customer_notes')
                                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- Item layanan --}}
            <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
                <div>
                    <h2 class="text-[15px] font-semibold text-ink">Item layanan</h2>
                    <p class="mt-1 text-[13px] text-muted">Harga terisi otomatis dari master layanan dan tersimpan sebagai snapshot pada pesanan.</p>
                </div>

                @if ($services->isEmpty())
                    <div class="mt-5 rounded-md border border-rose-300 bg-rose-50 px-4 py-3 text-[13px] text-rose-700">
                        Belum ada layanan aktif.
                        <a href="{{ route('admin.services.create') }}" class="inline-flex min-h-11 items-center font-medium underline underline-offset-4">Tambah layanan</a>
                        terlebih dahulu, lalu aktifkan layanannya.
                    </div>
                @endif

                <div id="order-items" class="mt-5 space-y-3">
                    @foreach ($itemRows as $index => $item)
                        @php
                            $selectedService = $services->firstWhere('id', (int) ($item['service_id'] ?? 0));
                        @endphp
                        <div class="order-item-row rounded-md border border-line bg-wash/50 p-3 sm:p-4">
                            <div class="grid grid-cols-1 items-start gap-3 sm:grid-cols-[minmax(0,1fr)_130px]">
                                <div>
                                    <label for="item-service-{{ $index }}" data-service-label class="block text-[11px] font-medium text-muted">Layanan</label>
                                    <select id="item-service-{{ $index }}" name="items[{{ $index }}][service_id]" data-item-service required class="{{ $inputClasses('items.'.$index.'.service_id') }} mt-1.5">
                                        <option value="" disabled @selected($selectedService === null)>Pilih layanan</option>
                                        @foreach ($services as $service)
                                            <option
                                                value="{{ $service->id }}"
                                                data-price="{{ $service->price }}"
                                                data-min-quantity="{{ $service->formattedMinQuantity() }}"
                                                data-estimated-hours="{{ $service->estimated_hours }}"
                                                data-unit-label="{{ $service->unit->shortLabel() }}"
                                                @selected((string) ($item['service_id'] ?? '') === (string) $service->id)
                                            >
                                                {{ $service->name }} — {{ $service->formattedPrice() }} / {{ $service->unit->shortLabel() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="item-quantity-{{ $index }}" data-quantity-label class="block text-[11px] font-medium text-muted">
                                        Jumlah <span data-item-unit class="text-muted/80">{{ $selectedService ? '('.$selectedService->unit->shortLabel().')' : '' }}</span>
                                    </label>
                                    <input id="item-quantity-{{ $index }}" name="items[{{ $index }}][quantity]" data-item-quantity type="number" step="0.01" min="0.01" inputmode="decimal" value="{{ $item['quantity'] ?? '' }}" placeholder="0" required class="{{ $inputClasses('items.'.$index.'.quantity') }} mt-1.5">
                                </div>

                                <div class="flex items-end justify-between gap-3 sm:col-span-2 sm:justify-end">
                                    <div class="lg:mr-2">
                                        <span class="block text-[11px] font-medium text-muted">Subtotal</span>
                                        <p data-item-subtotal class="mt-1.5 flex h-6 items-center text-[13px] font-medium text-ink tabular-nums">Rp 0</p>
                                    </div>
                                    <button type="button" data-remove-item aria-label="Hapus item" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md px-2.5 text-[13px] font-medium text-muted transition hover:text-rose-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <p data-item-min class="mt-2 text-[11px] text-muted">
                                @if ($selectedService)
                                    Minimal {{ $selectedService->formattedMinQuantity() }} {{ $selectedService->unit->shortLabel() }} · {{ $selectedService->formattedPrice() }} / {{ $selectedService->unit->shortLabel() }} · ±{{ $selectedService->formattedDuration() }}
                                @else
                                    Pilih layanan untuk melihat harga dan jumlah minimal.
                                @endif
                            </p>

                            @error('items.'.$index.'.service_id')
                                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                            @error('items.'.$index.'.quantity')
                                <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>

                @error('items')
                    <p class="mt-2 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                @enderror

                <button type="button" data-add-item class="mt-4 inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-md border border-dashed border-line-strong bg-paper px-3.5 py-2 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                    </svg>
                    Tambah item
                </button>

                <noscript>
                    <p class="mt-3 text-[11px] text-muted">Ringkasan harga dihitung oleh server saat pesanan disimpan.</p>
                </noscript>
            </section>

            {{-- Catatan pesanan --}}
            <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
                <div>
                    <h2 class="text-[15px] font-semibold text-ink">Catatan pesanan</h2>
                    <p class="mt-1 text-[13px] text-muted">Instruksi pengerjaan khusus untuk pesanan ini (opsional).</p>
                </div>
                <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Contoh: pisahkan pakaian putih dari pakaian berwarna." class="{{ $inputClasses('notes') }} mt-4 h-auto resize-y py-2.5">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </section>
        </div>

        <div class="space-y-6 lg:sticky lg:top-6">
            {{-- Ringkasan dan pembayaran --}}
            <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
                <h2 class="text-[15px] font-semibold text-ink">Ringkasan</h2>

                <dl class="mt-4 space-y-2.5 text-[13px]">
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Subtotal</dt>
                        <dd data-summary-subtotal class="font-medium text-ink tabular-nums">Rp 0</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Diskon</dt>
                        <dd data-summary-discount class="font-medium text-rose-600 tabular-nums">-Rp 0</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Biaya antar-jemput</dt>
                        <dd data-summary-delivery class="font-medium text-ink tabular-nums">Rp 0</dd>
                    </div>
                </dl>

                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <div>
                        <label for="discount_type" class="block text-xs font-medium text-ink-soft">Jenis diskon</label>
                        <select id="discount_type" name="discount_type" class="{{ $inputClasses('discount_type') }} mt-1.5">
                            @foreach ($discountTypes as $discountType)
                                <option value="{{ $discountType->value }}" @selected(old('discount_type', 'fixed') === $discountType->value)>{{ $discountType->label() }}</option>
                            @endforeach
                        </select>
                        @error('discount_type')
                            <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="discount_value" class="block text-xs font-medium text-ink-soft"><span data-discount-label>Nominal (Rp)</span></label>
                        <input id="discount_value" name="discount_value" type="number" min="0" step="1" inputmode="numeric" value="{{ old('discount_value') }}" placeholder="0" class="{{ $inputClasses('discount_value') }} mt-1.5">
                        @error('discount_value')
                            <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="delivery_fee" class="block text-xs font-medium text-ink-soft">Biaya antar-jemput (Rp)</label>
                        <input id="delivery_fee" name="delivery_fee" type="number" min="0" step="1" inputmode="numeric" value="{{ old('delivery_fee') }}" placeholder="0" class="{{ $inputClasses('delivery_fee') }} mt-1.5">
                        <p class="mt-1.5 text-[11px] text-muted">Opsional. Isi 0 bila pelanggan datang sendiri.</p>
                        @error('delivery_fee')
                            <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 flex items-baseline justify-between border-t border-line pt-4">
                    <p class="text-sm font-medium text-ink">Total</p>
                    <p data-summary-total class="text-lg font-semibold text-ink tabular-nums">Rp 0</p>
                </div>

                <div class="mt-4">
                    <label for="paid_amount" class="block text-xs font-medium text-ink-soft">Dibayar sekarang (DP)</label>
                    <input id="paid_amount" name="paid_amount" type="number" min="0" step="1" inputmode="numeric" value="{{ old('paid_amount') }}" placeholder="0" class="{{ $inputClasses('paid_amount') }} mt-1.5">
                    <p class="mt-1.5 text-[11px] text-muted">Status pembayaran terisi otomatis: belum dibayar, DP, atau lunas.</p>
                    @error('paid_amount')
                        <p class="mt-1.5 text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-3 flex items-center justify-between text-[13px]">
                    <p class="text-muted">Sisa tagihan</p>
                    <p data-summary-remaining class="font-medium text-ink tabular-nums">Rp 0</p>
                </div>

                <button type="submit" class="mt-5 inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-brand px-4 py-2 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                    Simpan Pesanan
                </button>
                <a href="{{ route('admin.orders.index') }}" class="mt-2 inline-flex min-h-11 w-full items-center justify-center rounded-md border border-line-strong bg-paper px-4 py-2 text-[13px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                    Batal
                </a>
            </section>

            {{-- Estimasi selesai --}}
            <section class="rounded-lg border border-line bg-paper p-5 sm:p-6">
                <h2 class="text-[15px] font-semibold text-ink">Estimasi selesai</h2>
                <p class="mt-1 text-[13px] text-muted">Terisi otomatis dari durasi layanan terlama, bisa diubah manual.</p>

                <label for="estimated_completed_at" class="mt-4 block text-xs font-medium text-ink-soft">Selesai pada</label>
                <input id="estimated_completed_at" name="estimated_completed_at" type="datetime-local" value="{{ $estimateValue }}" class="{{ $inputClasses('estimated_completed_at') }} mt-1.5 tabular-nums">
                <button type="button" data-reset-estimate class="mt-1 inline-flex min-h-11 cursor-pointer items-center text-xs font-medium text-brand transition hover:text-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                    Gunakan estimasi otomatis
                </button>
                @error('estimated_completed_at')
                    <p class="text-[11px] font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </section>
        </div>
    </form>
@endsection
