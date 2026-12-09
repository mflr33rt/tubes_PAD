<?php

namespace App\Http\Requests;

use App\Models\CollectionPoint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CollectionPointRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('collection_points')->ignore($this->route('point'))],
            'location' => ['required', 'string', 'max:150'],
            'capacity_kg' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['active' => $this->boolean('active')]);
    }

    /** Kapasitas baru tidak boleh lebih kecil dari muatan TPS saat ini. */
    public function after(): array
    {
        return [function (Validator $validator) {
            $point = $this->route('point');
            if (! $point instanceof CollectionPoint || $validator->errors()->has('capacity_kg')) {
                return;
            }
            $load = $point->currentLoadKg();
            if ((float) $this->input('capacity_kg') < $load) {
                $validator->errors()->add('capacity_kg', sprintf(
                    'Kapasitas tidak boleh lebih kecil dari muatan saat ini (%s kg).', number_format($load, 2, ',', '.')
                ));
            }
        }];
    }
}
