<?php

namespace App\Http\Requests\Admin;

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Unique;

class ServiceRequest extends FormRequest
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
            'code' => strtoupper(trim((string) $this->input('code'))),
            'name' => trim((string) $this->input('name')),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string|Enum|Unique>>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('services', 'code')->ignore($this->route('service')),
            ],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::enum(ServiceCategory::class)],
            'unit' => ['required', Rule::enum(ServiceUnit::class)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'estimated_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'min_quantity' => ['required', 'numeric', 'min:0.1', 'max:1000'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom validation messages for service fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode layanan wajib diisi.',
            'code.max' => 'Kode layanan maksimal 30 karakter.',
            'code.regex' => 'Kode layanan hanya boleh huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'code.unique' => 'Kode layanan sudah digunakan.',
            'name.required' => 'Nama layanan wajib diisi.',
            'name.max' => 'Nama layanan maksimal 120 karakter.',
            'category.required' => 'Kategori layanan wajib dipilih.',
            'unit.required' => 'Satuan harga wajib dipilih.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa bilangan bulat Rupiah.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'estimated_hours.required' => 'Estimasi durasi wajib diisi.',
            'estimated_hours.integer' => 'Estimasi durasi harus berupa angka jam.',
            'estimated_hours.min' => 'Estimasi durasi minimal 1 jam.',
            'min_quantity.required' => 'Minimal order wajib diisi.',
            'min_quantity.numeric' => 'Minimal order harus berupa angka.',
            'min_quantity.min' => 'Minimal order minimal 0.1.',
        ];
    }
}
