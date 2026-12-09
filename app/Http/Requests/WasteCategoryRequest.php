<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WasteCategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]+$/', Rule::unique('waste_categories')->ignore($this->route('category'))],
            'name' => ['required', 'string', 'max:60'],
            'is_residue' => ['boolean'],
            'is_hazardous' => ['boolean'],
            'default_price_per_kg' => ['required', 'numeric', 'min:0', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return ['code.regex' => 'Kode hanya boleh huruf kapital dan angka, tanpa spasi (mis. PLS).'];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'is_residue' => $this->boolean('is_residue'),
            'is_hazardous' => $this->boolean('is_hazardous'),
        ]);
    }
}
