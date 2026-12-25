// Sidebar drawer for small screens.
const sidebar = document.querySelector('[data-sidebar]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarBackdrop = document.querySelector('[data-sidebar-backdrop]');
const adminTopbar = document.querySelector('[data-admin-topbar]');
const mainContent = document.querySelector('#main-content');

const focusableSelector = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

const isDesktop = () => window.innerWidth >= 1024;
const isSidebarOpen = () => sidebar !== null && !sidebar.classList.contains('-translate-x-full');

let sidebarTrigger = null;

const setBackgroundInert = (inert) => {
    [adminTopbar, mainContent].forEach((element) => {
        if (!element) {
            return;
        }

        if (inert) {
            element.setAttribute('inert', '');
        } else {
            element.removeAttribute('inert');
        }
    });
};

const setSidebarOpen = (open, { restoreFocus = true } = {}) => {
    if (!sidebar) {
        return;
    }

    sidebar.classList.toggle('-translate-x-full', !open);
    sidebar.classList.toggle('translate-x-0', open);
    sidebar.inert = !open && !isDesktop();
    sidebarBackdrop?.classList.toggle('hidden', !open);
    sidebarToggle?.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('overflow-hidden', open && !isDesktop());
    setBackgroundInert(open && !isDesktop());

    if (open) {
        sidebarTrigger = document.activeElement instanceof HTMLElement
            ? document.activeElement
            : sidebarToggle;

        window.requestAnimationFrame(() => {
            sidebar.querySelector('[data-sidebar-close]')?.focus();
        });
    } else if (restoreFocus && sidebarTrigger instanceof HTMLElement) {
        sidebarTrigger.focus();
    }
};

if (sidebar) {
    sidebar.inert = !isDesktop() && !isSidebarOpen();
}

sidebarToggle?.addEventListener('click', () => {
    setSidebarOpen(!isSidebarOpen(), { restoreFocus: false });
});

sidebarBackdrop?.addEventListener('click', () => setSidebarOpen(false));

document.querySelectorAll('[data-sidebar-close]').forEach((element) => {
    element.addEventListener('click', () => setSidebarOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (!isSidebarOpen() || isDesktop()) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        setSidebarOpen(false);

        return;
    }

    if (event.key !== 'Tab') {
        return;
    }

    const focusableElements = Array.from(sidebar.querySelectorAll(focusableSelector))
        .filter((element) => element.offsetParent !== null);

    if (focusableElements.length === 0) {
        return;
    }

    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];

    if (!sidebar.contains(document.activeElement)) {
        event.preventDefault();
        (event.shiftKey ? lastElement : firstElement).focus();

        return;
    }

    if (event.shiftKey && document.activeElement === firstElement) {
        event.preventDefault();
        lastElement.focus();
    } else if (!event.shiftKey && document.activeElement === lastElement) {
        event.preventDefault();
        firstElement.focus();
    }
});

window.addEventListener('resize', () => {
    if (!sidebar) {
        return;
    }

    if (isDesktop()) {
        setSidebarOpen(false, { restoreFocus: false });
        sidebarBackdrop?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        setBackgroundInert(false);
        sidebar.inert = false;
    } else {
        sidebar.inert = !isSidebarOpen();
        setBackgroundInert(isSidebarOpen());
        document.body.classList.toggle('overflow-hidden', isSidebarOpen());
    }
});

// Order creation form (only present on the create page).
const orderForm = document.querySelector('[data-order-form]');

if (orderForm) {
    const formatRupiah = (value) => `Rp ${Math.round(value).toLocaleString('id-ID')}`;

    const parseNumber = (value) => {
        const parsed = parseFloat(String(value ?? '').replace(',', '.'));

        return Number.isFinite(parsed) ? parsed : 0;
    };

    const existingCustomerBlock = orderForm.querySelector('[data-customer-existing]');
    const newCustomerBlock = orderForm.querySelector('[data-customer-new]');
    const customerSelect = orderForm.querySelector('#customer_id');
    const customerNameInput = orderForm.querySelector('#customer_name');

    const syncCustomerMode = () => {
        const isNew = orderForm.querySelector('[data-customer-mode]:checked')?.value === 'new';

        existingCustomerBlock?.classList.toggle('hidden', isNew);
        newCustomerBlock?.classList.toggle('hidden', !isNew);

        if (customerSelect) {
            customerSelect.required = !isNew;
        }

        if (customerNameInput) {
            customerNameInput.required = isNew;
        }
    };

    orderForm.querySelectorAll('[data-customer-mode]').forEach((input) => {
        input.addEventListener('change', syncCustomerMode);
    });

    const itemsContainer = orderForm.querySelector('#order-items');
    const estimateInput = orderForm.querySelector('[name="estimated_completed_at"]');
    let estimateManuallyEdited = false;

    const selectedServiceOption = (row) => {
        const select = row.querySelector('[data-item-service]');
        const option = select?.selectedOptions?.[0] ?? null;

        return option?.value ? option : null;
    };

    const formatLocalDateTime = (date) => {
        const pad = (part) => String(part).padStart(2, '0');

        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    };

    const updateEstimate = () => {
        if (!estimateInput || estimateManuallyEdited) {
            return;
        }

        let maxHours = 0;

        itemsContainer?.querySelectorAll('.order-item-row').forEach((row) => {
            const option = selectedServiceOption(row);

            if (option) {
                maxHours = Math.max(maxHours, parseNumber(option.dataset.estimatedHours));
            }
        });

        if (maxHours > 0) {
            estimateInput.value = formatLocalDateTime(new Date(Date.now() + maxHours * 60 * 60 * 1000));
        }
    };

    const recalculate = () => {
        let subtotal = 0;

        itemsContainer?.querySelectorAll('.order-item-row').forEach((row) => {
            const option = selectedServiceOption(row);
            const quantity = parseNumber(row.querySelector('[data-item-quantity]')?.value);
            const lineTotal = option ? Math.round(parseNumber(option.dataset.price) * quantity) : 0;

            subtotal += lineTotal;

            const subtotalElement = row.querySelector('[data-item-subtotal]');

            if (subtotalElement) {
                subtotalElement.textContent = formatRupiah(lineTotal);
            }
        });

        const discountTypeSelect = orderForm.querySelector('[name="discount_type"]');
        const discountValue = parseNumber(orderForm.querySelector('[name="discount_value"]')?.value);
        const discountAmount = discountTypeSelect?.value === 'percent'
            ? Math.round(subtotal * Math.min(discountValue, 100) / 100)
            : Math.min(discountValue, subtotal);
        const deliveryFee = parseNumber(orderForm.querySelector('[name="delivery_fee"]')?.value);
        const total = Math.max(subtotal - discountAmount + deliveryFee, 0);
        const paidAmount = parseNumber(orderForm.querySelector('[name="paid_amount"]')?.value);

        const discountLabel = orderForm.querySelector('[data-discount-label]');

        if (discountLabel) {
            discountLabel.textContent = discountTypeSelect?.selectedOptions?.[0]?.textContent?.trim() ?? 'Nominal (Rp)';
        }

        const setSummary = (selector, value) => {
            const element = orderForm.querySelector(selector);

            if (element) {
                element.textContent = value;
            }
        };

        setSummary('[data-summary-subtotal]', formatRupiah(subtotal));
        setSummary('[data-summary-discount]', `-${formatRupiah(discountAmount)}`);
        setSummary('[data-summary-delivery]', formatRupiah(deliveryFee));
        setSummary('[data-summary-total]', formatRupiah(total));
        setSummary('[data-summary-remaining]', formatRupiah(Math.max(total - paidAmount, 0)));
    };

    const syncRowMeta = (row) => {
        const option = selectedServiceOption(row);
        const unitElement = row.querySelector('[data-item-unit]');
        const quantityInput = row.querySelector('[data-item-quantity]');
        const hintElement = row.querySelector('[data-item-min]');

        if (unitElement) {
            unitElement.textContent = option ? `(${option.dataset.unitLabel ?? ''})` : '';
        }

        if (quantityInput) {
            const isIntegerUnit = option && ['pcs', 'set'].includes(option.dataset.unitLabel ?? '');

            quantityInput.step = isIntegerUnit ? '1' : '0.1';
            quantityInput.min = option?.dataset.minQuantity ?? '0';
            quantityInput.inputMode = isIntegerUnit ? 'numeric' : 'decimal';
        }

        if (hintElement) {
            hintElement.textContent = option
                ? `Minimal ${option.dataset.minQuantity} ${option.dataset.unitLabel ?? ''} · ${formatRupiah(parseNumber(option.dataset.price))}/${option.dataset.unitLabel ?? ''}`
                : 'Pilih layanan untuk melihat harga dan jumlah minimal.';
        }
    };

    const reindexRows = () => {
        itemsContainer?.querySelectorAll('.order-item-row').forEach((row, index) => {
            const serviceSelect = row.querySelector('[data-item-service]');
            const quantityInput = row.querySelector('[data-item-quantity]');
            const serviceLabel = row.querySelector('[data-service-label]');
            const quantityLabel = row.querySelector('[data-quantity-label]');

            if (serviceSelect) {
                serviceSelect.name = `items[${index}][service_id]`;
                serviceSelect.id = `item-service-${index}`;
            }

            if (quantityInput) {
                quantityInput.name = `items[${index}][quantity]`;
                quantityInput.id = `item-quantity-${index}`;
            }

            if (serviceLabel) {
                serviceLabel.htmlFor = `item-service-${index}`;
            }

            if (quantityLabel) {
                quantityLabel.htmlFor = `item-quantity-${index}`;
            }
        });
    };

    const clearRow = (row) => {
        row.querySelectorAll('select, input').forEach((element) => {
            element.value = '';
        });

        syncRowMeta(row);
    };

    orderForm.querySelector('[data-add-item]')?.addEventListener('click', () => {
        const templateRow = itemsContainer?.querySelector('.order-item-row');

        if (!templateRow) {
            return;
        }

        const row = templateRow.cloneNode(true);
        clearRow(row);
        itemsContainer.appendChild(row);
        reindexRows();
        recalculate();
        row.querySelector('[data-item-service]')?.focus();
    });

    itemsContainer?.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-item]');

        if (!removeButton) {
            return;
        }

        const row = removeButton.closest('.order-item-row');

        if (!row) {
            return;
        }

        if (itemsContainer.querySelectorAll('.order-item-row').length > 1) {
            row.remove();
        } else {
            clearRow(row);
        }

        reindexRows();
        recalculate();
        updateEstimate();
    });

    itemsContainer?.addEventListener('change', (event) => {
        const row = event.target.closest('.order-item-row');

        if (row && event.target.matches('[data-item-service]')) {
            syncRowMeta(row);
            updateEstimate();
        }

        recalculate();
    });

    itemsContainer?.addEventListener('input', recalculate);

    orderForm.addEventListener('input', (event) => {
        if (event.target.name === 'estimated_completed_at') {
            estimateManuallyEdited = true;
        }

        if (['discount_type', 'discount_value', 'delivery_fee', 'paid_amount'].includes(event.target.name)) {
            recalculate();
        }
    });

    orderForm.addEventListener('change', (event) => {
        if (event.target.name === 'discount_type') {
            recalculate();
        }
    });

    orderForm.querySelector('[data-reset-estimate]')?.addEventListener('click', () => {
        estimateManuallyEdited = false;
        updateEstimate();
    });

    syncCustomerMode();
    itemsContainer?.querySelectorAll('.order-item-row').forEach(syncRowMeta);
    reindexRows();
    recalculate();
}

// Confirmation dialog for deleting data or changing options.
const confirmDialog = document.querySelector('[data-confirm-dialog]');

if (typeof HTMLDialogElement !== 'undefined' && confirmDialog instanceof HTMLDialogElement) {
    const confirmTitle = confirmDialog.querySelector('[data-confirm-title]');
    const confirmMessage = confirmDialog.querySelector('[data-confirm-message]');
    const confirmIcon = confirmDialog.querySelector('[data-confirm-icon]');
    const confirmAccept = confirmDialog.querySelector('[data-confirm-accept]');
    const confirmCancel = confirmDialog.querySelector('[data-confirm-cancel]');

    const confirmTones = {
        danger: {
            icon: 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600',
            accept: 'inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-rose-600 px-4 text-[13px] font-medium text-paper transition hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/30 sm:min-w-[7.5rem]',
        },
        primary: {
            icon: 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand-deep',
            accept: 'inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md bg-brand px-4 text-[13px] font-medium text-paper transition hover:bg-brand-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/30 sm:min-w-[7.5rem]',
        },
    };

    let pendingConfirmForm = null;
    let pendingConfirmSubmitter = null;
    let confirmReturnFocusTo = null;

    const openConfirmDialog = (form, submitter) => {
        const tone = confirmTones[form.dataset.confirmTone] ?? confirmTones.danger;

        pendingConfirmForm = form;
        pendingConfirmSubmitter = submitter ?? null;
        confirmReturnFocusTo = submitter ?? document.activeElement;

        if (confirmTitle) {
            confirmTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi';
        }

        if (confirmMessage) {
            confirmMessage.textContent = form.dataset.confirmMessage || '';
        }

        if (confirmIcon) {
            confirmIcon.className = tone.icon;
        }

        if (confirmAccept) {
            confirmAccept.className = tone.accept;
            confirmAccept.textContent = form.dataset.confirmAction || 'Lanjutkan';
        }

        confirmDialog.showModal();
        confirmCancel?.focus();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-title')) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;

            return;
        }

        event.preventDefault();
        openConfirmDialog(form, event.submitter);
    });

    confirmCancel?.addEventListener('click', () => {
        confirmDialog.close('cancel');
    });

    confirmAccept?.addEventListener('click', () => {
        const form = pendingConfirmForm;
        const submitter = pendingConfirmSubmitter;

        pendingConfirmForm = null;
        pendingConfirmSubmitter = null;
        confirmDialog.close('confirm');

        if (!form) {
            return;
        }

        form.dataset.confirmed = 'true';

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit(submitter ?? undefined);
        } else {
            form.submit();
        }
    });

    confirmDialog.addEventListener('click', (event) => {
        if (event.target === confirmDialog) {
            confirmDialog.close('cancel');
        }
    });

    confirmDialog.addEventListener('close', () => {
        pendingConfirmForm = null;
        pendingConfirmSubmitter = null;

        const focusTarget = confirmReturnFocusTo;
        confirmReturnFocusTo = null;

        if (focusTarget instanceof HTMLElement && focusTarget.isConnected) {
            focusTarget.focus();
        }
    });
}

// Order options dialog for the "Opsi" button next to the one-tap status action.
document.querySelectorAll('[data-options-trigger]').forEach((trigger) => {
    const optionsDialog = trigger
        .closest('[data-order-actions]')
        ?.querySelector('[data-options-dialog]');

    if (typeof HTMLDialogElement === 'undefined' || !(optionsDialog instanceof HTMLDialogElement)) {
        return;
    }

    trigger.addEventListener('click', () => {
        optionsDialog.showModal();
        optionsDialog.querySelector('[data-options-close]')?.focus();
    });

    optionsDialog.querySelectorAll('[data-options-close]').forEach((button) => {
        button.addEventListener('click', () => {
            optionsDialog.close('cancel');
        });
    });

    optionsDialog.addEventListener('click', (event) => {
        if (event.target === optionsDialog) {
            optionsDialog.close('cancel');
        }
    });

    optionsDialog.addEventListener('close', () => {
        if (trigger.isConnected) {
            trigger.focus();
        }
    });

    if (optionsDialog.hasAttribute('data-open-on-load') && trigger.offsetParent !== null) {
        optionsDialog.showModal();
    }
});
