<?php

namespace App\Http\Requests\Admin;

use App\Enums\DiscountType;
use App\Enums\ServiceUnit;
use App\Models\Service;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->canAccessAdmin() ?? false;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $discountValue = $this->input('discount_value');
        $deliveryFee = $this->input('delivery_fee');
        $paidAmount = $this->input('paid_amount');

        $this->merge([
            'customer_mode' => $this->input('customer_mode', 'existing'),
            'customer_name' => trim((string) $this->input('customer_name')),
            'customer_phone' => trim((string) $this->input('customer_phone')),
            'customer_address' => trim((string) $this->input('customer_address')),
            'customer_notes' => trim((string) $this->input('customer_notes')),
            'notes' => trim((string) $this->input('notes')),
            'discount_type' => $this->input('discount_type', DiscountType::Fixed->value),
            'discount_value' => $discountValue === '' || $discountValue === null ? 0 : $discountValue,
            'delivery_fee' => $deliveryFee === '' || $deliveryFee === null ? 0 : $deliveryFee,
            'paid_amount' => $paidAmount === '' || $paidAmount === null ? 0 : $paidAmount,
            'estimated_completed_at' => $this->input('estimated_completed_at') ?: null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isNewCustomer = $this->input('customer_mode') === 'new';
        $maxDiscountValue = $this->input('discount_type') === DiscountType::Percent->value ? 100 : 100000000;

        return [
            'customer_mode' => ['required', Rule::in(['existing', 'new'])],
            'customer_id' => [
                Rule::requiredIf(fn (): bool => ! $isNewCustomer),
                'nullable',
                'integer',
                Rule::exists('customers', 'id'),
            ],
            'customer_name' => [
                Rule::requiredIf(fn (): bool => $isNewCustomer),
                'nullable',
                'string',
                'max:100',
            ],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'customer_notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.service_id' => [
                'required',
                'integer',
                Rule::exists('services', 'id')->where('is_active', true),
            ],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01', 'max:1000'],
            'discount_type' => ['nullable', Rule::enum(DiscountType::class)],
            'discount_value' => ['nullable', 'integer', 'min:0', 'max:'.$maxDiscountValue],
            'delivery_fee' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'paid_amount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'estimated_completed_at' => ['nullable', 'date'],
        ];
    }

    /**
     * Validate item minimum quantities and money totals that depend on stored prices.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $items = $this->input('items');

            if (! is_array($items) || $items === []) {
                return;
            }

            $serviceIds = collect($items)
                ->pluck('service_id')
                ->filter(fn (mixed $id): bool => is_numeric($id))
                ->map(fn (mixed $id): int => (int) $id)
                ->unique()
                ->all();

            $services = Service::query()
                ->whereIn('id', $serviceIds)
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $computable = true;

            foreach ($items as $index => $item) {
                $service = $services->get((int) ($item['service_id'] ?? 0));

                if ($service === null || ! is_numeric($item['quantity'] ?? null)) {
                    $computable = false;

                    continue;
                }

                $quantity = (float) $item['quantity'];

                if ($quantity < (float) $service->min_quantity) {
                    $validator->errors()->add(
                        "items.{$index}.quantity",
                        "Jumlah minimal untuk {$service->name} adalah {$service->formattedMinQuantity()} {$service->unit->shortLabel()}.",
                    );
                }

                if (in_array($service->unit, [ServiceUnit::Pcs, ServiceUnit::Set], true)
                    && floor($quantity) !== $quantity) {
                    $validator->errors()->add(
                        "items.{$index}.quantity",
                        "Jumlah untuk {$service->name} harus bilangan bulat karena satuannya {$service->unit->shortLabel()}.",
                    );
                }

                $subtotal += (int) round($service->price * $quantity);
            }

            if (! $computable) {
                return;
            }

            $discountValue = (int) $this->input('discount_value', 0);
            $discountAmount = $this->input('discount_type') === DiscountType::Percent->value
                ? (int) round($subtotal * $discountValue / 100)
                : min($discountValue, $subtotal);

            if ($this->input('discount_type') !== DiscountType::Percent->value && $discountValue > $subtotal) {
                $validator->errors()->add('discount_value', 'Diskon nominal tidak boleh melebihi subtotal.');
            }

            $totalPrice = $subtotal - $discountAmount + (int) $this->input('delivery_fee', 0);

            if ((int) $this->input('paid_amount', 0) > $totalPrice) {
                $validator->errors()->add('paid_amount', 'Uang yang dibayar melebihi total tagihan.');
            }
        });
    }

    /**
     * Get custom validation messages for order fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_mode.required' => 'Pilih pelanggan lama atau pelanggan baru.',
            'customer_mode.in' => 'Pilihan pelanggan tidak valid.',
            'customer_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'customer_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
            'customer_name.required' => 'Nama pelanggan baru wajib diisi.',
            'customer_name.max' => 'Nama pelanggan maksimal 100 karakter.',
            'customer_phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'items.required' => 'Tambahkan minimal satu item layanan.',
            'items.min' => 'Tambahkan minimal satu item layanan.',
            'items.max' => 'Maksimal 20 item dalam satu pesanan.',
            'items.*.service_id.required' => 'Pilih layanan untuk setiap item.',
            'items.*.service_id.exists' => 'Layanan yang dipilih tidak ditemukan atau sudah nonaktif.',
            'items.*.quantity.required' => 'Isi jumlah untuk setiap item.',
            'items.*.quantity.numeric' => 'Jumlah harus berupa angka.',
            'items.*.quantity.min' => 'Jumlah minimal 0,01.',
            'items.*.quantity.max' => 'Jumlah maksimal 1000.',
            'discount_value.integer' => 'Diskon harus berupa bilangan bulat.',
            'discount_value.min' => 'Diskon tidak boleh kurang dari 0.',
            'discount_value.max' => 'Nilai diskon melebihi batas yang diizinkan.',
            'delivery_fee.integer' => 'Biaya antar-jemput harus berupa bilangan bulat Rupiah.',
            'delivery_fee.min' => 'Biaya antar-jemput tidak boleh kurang dari 0.',
            'paid_amount.integer' => 'Nominal dibayar harus berupa bilangan bulat Rupiah.',
            'paid_amount.min' => 'Nominal dibayar tidak boleh kurang dari 0.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
            'estimated_completed_at.date' => 'Estimasi selesai harus berupa tanggal dan waktu yang benar.',
        ];
    }
}
