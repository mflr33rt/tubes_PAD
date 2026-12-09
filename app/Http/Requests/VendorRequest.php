<?php

namespace App\Http\Requests;

use App\Enums\VendorType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('vendors')->ignore($this->route('vendor'))],
            'type' => ['required', Rule::enum(VendorType::class)],
            'licensed' => ['boolean'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
        ];
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Telepon hanya boleh berisi angka, spasi, +, -, dan tanda kurung.'];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['licensed' => $this->boolean('licensed')]);
    }
}
