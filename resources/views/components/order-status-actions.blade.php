@props(['order'])

@use('App\Enums\OrderStatus')

@php
    $status = $order->status;
    $nextStatus = $status->next();
    $otherStatuses = array_values(array_filter(
        $status->allowedTransitions(),
        fn (OrderStatus $target): bool => $target !== $nextStatus && $target !== OrderStatus::Cancelled,
    ));
    $canCancel = $status->canTransitionTo(OrderStatus::Cancelled);
    $hasOptions = $otherStatuses !== [] || $canCancel;
    $isSubmittedOrder = (string) old('order_id') === (string) $order->id;
    $hasErrorsForOrder = $isSubmittedOrder && $errors->any();
@endphp

@if ($nextStatus !== null || $hasOptions)
    <div {{ $attributes->merge(['class' => 'flex flex-wrap items-start gap-2']) }} data-order-actions>
        @if ($nextStatus !== null)
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $nextStatus->value }}">
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <button type="submit"
                        aria-label="Ubah status ke {{ $nextStatus->label() }}"
                        class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-brand px-3 text-[12px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                    {{ $status->nextActionLabel() }}
                </button>
            </form>
        @endif

        @if ($hasOptions)
            <button type="button"
                    data-options-trigger
                    aria-haspopup="dialog"
                    class="inline-flex min-h-11 cursor-pointer items-center gap-1 rounded-md border border-line-strong bg-paper px-2.5 text-[12px] font-medium text-ink-soft transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                Opsi
                <svg class="h-3.5 w-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <dialog data-options-dialog
                    aria-label="Opsi pesanan {{ $order->order_number }}"
                    @if ($hasErrorsForOrder) data-open-on-load @endif
                    class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-sm overflow-y-auto rounded-lg border border-line bg-paper p-0 text-ink shadow-[0_24px_60px_-20px_rgba(27,36,31,0.45)]">
                <div class="flex items-start justify-between gap-3 border-b border-line px-5 py-4">
                    <div class="min-w-0">
                        <h2 class="text-[15px] font-semibold leading-snug text-ink">Opsi pesanan</h2>
                        <p class="mt-0.5 font-mono text-[11px] tracking-wide text-muted">{{ $order->order_number }}</p>
                    </div>
                    <button type="button"
                            data-options-close
                            aria-label="Tutup opsi pesanan"
                            class="-mr-1.5 flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-md text-muted transition hover:bg-wash hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-4 px-5 py-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[11px] font-medium text-muted">Status saat ini</span>
                        <x-order-status :status="$status" />
                    </div>

                    @if ($isSubmittedOrder && $errors->has('status'))
                        <p class="text-[11px] font-medium text-rose-600" role="alert">{{ $errors->first('status') }}</p>
                    @endif

                    @if ($otherStatuses !== [])
                        <div class="space-y-1.5">
                            <p class="text-[11px] font-medium text-muted">Lompat ke status</p>

                            @foreach ($otherStatuses as $targetStatus)
                                <form method="POST"
                                      action="{{ route('admin.orders.update-status', $order) }}"
                                      data-confirm-title="Ubah status pesanan?"
                                      data-confirm-message="Status pesanan {{ $order->order_number }} akan diubah dari {{ $status->label() }} menjadi {{ $targetStatus->label() }}."
                                      data-confirm-action="Ubah ke {{ $targetStatus->label() }}"
                                      data-confirm-tone="primary">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $targetStatus->value }}">
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    <button type="submit"
                                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-between gap-2 rounded-md border border-line bg-paper px-3 text-left text-[12px] font-medium text-ink transition hover:border-brand/40 hover:bg-brand-soft/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                                        <span>Ubah ke {{ $targetStatus->label() }}</span>
                                        <svg class="h-3.5 w-3.5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    @if ($canCancel)
                        <form method="POST"
                              action="{{ route('admin.orders.update-status', $order) }}"
                              @class(['space-y-2', 'border-t border-line pt-4' => $otherStatuses !== []])
                              data-confirm-title="Batalkan pesanan?"
                              data-confirm-message="Pesanan {{ $order->order_number }} akan dibatalkan. Status yang sudah dibatalkan tidak bisa diubah lagi."
                              data-confirm-action="Batalkan pesanan"
                              data-confirm-tone="danger">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ OrderStatus::Cancelled->value }}">
                            <input type="hidden" name="order_id" value="{{ $order->id }}">

                            <label class="block">
                                <span class="block text-[11px] font-medium text-muted">Alasan pembatalan <span class="text-rose-500">*</span></span>
                                <textarea name="cancellation_reason"
                                          rows="2"
                                          required
                                          minlength="3"
                                          maxlength="500"
                                          placeholder="Contoh: Pelanggan membatalkan pesanan"
                                          class="mt-1 block w-full rounded-md border border-line-strong bg-paper px-2.5 py-2 text-[12px] text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">{{ $isSubmittedOrder ? old('cancellation_reason') : '' }}</textarea>
                            </label>

                            @if ($isSubmittedOrder && $errors->has('cancellation_reason'))
                                <p class="text-[11px] font-medium text-rose-600" role="alert">{{ $errors->first('cancellation_reason') }}</p>
                            @endif

                            <button type="submit"
                                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-rose-200 bg-rose-50 px-3 text-[12px] font-medium text-rose-700 transition hover:border-rose-300 hover:bg-rose-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30">
                                Batalkan pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </dialog>
        @endif
    </div>
@endif
