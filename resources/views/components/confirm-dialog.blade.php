<dialog data-confirm-dialog
        aria-labelledby="confirm-dialog-title"
        aria-describedby="confirm-dialog-message"
        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-lg border border-line bg-paper p-0 text-ink shadow-[0_24px_60px_-20px_rgba(27,36,31,0.45)]">
    <div class="p-5 sm:p-6">
        <div class="flex items-start gap-3.5">
            <span data-confirm-icon
                  aria-hidden="true"
                  class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 8v5" stroke-linecap="round" />
                    <circle cx="12" cy="16.25" r=".75" fill="currentColor" stroke="none" />
                    <path d="M10.3 4.4 3.4 17a1.8 1.8 0 0 0 1.6 2.7h14a1.8 1.8 0 0 0 1.6-2.7L13.7 4.4a2 2 0 0 0-3.4 0Z" stroke-linejoin="round" />
                </svg>
            </span>

            <div class="min-w-0">
                <h2 id="confirm-dialog-title" data-confirm-title class="text-[15px] font-semibold leading-snug text-ink">Konfirmasi</h2>
                <p id="confirm-dialog-message" data-confirm-message class="mt-1.5 text-[13px] leading-relaxed text-muted"></p>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-end">
            <button type="button"
                    data-confirm-cancel
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md border border-line-strong bg-paper px-4 text-[13px] font-medium text-ink transition hover:bg-wash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30">
                Batal
            </button>
            <button type="button"
                    data-confirm-accept
                    class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-rose-600 px-4 text-[13px] font-medium text-paper transition hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30 sm:min-w-[7.5rem]">
                Ya, lanjutkan
            </button>
        </div>
    </div>
</dialog>
