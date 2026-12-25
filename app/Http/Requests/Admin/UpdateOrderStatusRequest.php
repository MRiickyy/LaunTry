<?php

namespace App\Http\Requests\Admin;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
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
        $this->merge([
            'status' => trim((string) $this->input('status')),
            'cancellation_reason' => trim((string) $this->input('cancellation_reason')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in(array_map(
                    fn (OrderStatus $status): string => $status->value,
                    OrderStatus::cases(),
                )),
            ],
            'cancellation_reason' => [
                'nullable',
                'required_if:status,'.OrderStatus::Cancelled->value,
                'string',
                'min:3',
                'max:500',
            ],
        ];
    }

    /**
     * Get custom validation messages for the status update.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.string' => 'Status pesanan tidak valid.',
            'status.in' => 'Status pesanan tidak valid.',
            'cancellation_reason.required_if' => 'Alasan pembatalan wajib diisi.',
            'cancellation_reason.string' => 'Alasan pembatalan tidak valid.',
            'cancellation_reason.min' => 'Alasan pembatalan minimal 3 karakter.',
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ];
    }
}
