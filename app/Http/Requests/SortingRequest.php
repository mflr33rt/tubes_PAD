<?php

namespace App\Http\Requests;

use App\Models\CollectionPoint;
use App\Models\Sorting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validasi pemilahan: berat tidak negatif, total > 0, dan tidak melebihi muatan TPS.
 */
class SortingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'collection_point_id' => ['required', 'integer', 'exists:collection_points,id'],
            'waste_category_id' => ['required', 'integer', 'exists:waste_categories,id'],
            'sorted_kg' => ['required', 'numeric', 'min:0', 'max:5000'],
            'rejected_kg' => ['required', 'numeric', 'min:0', 'max:5000'],
            'sorted_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->hasAny(['collection_point_id', 'sorted_kg', 'rejected_kg'])) {
                return;
            }
            $total = (float) $this->input('sorted_kg') + (float) $this->input('rejected_kg');
            if ($total <= 0) {
                $validator->errors()->add('sorted_kg', 'Total berat terpilah dan residu harus lebih dari 0 kg.');

                return;
            }

            $point = CollectionPoint::find($this->integer('collection_point_id'));
            $load = $point->currentLoadKg();
            $existing = $this->route('sorting');
            if ($existing instanceof Sorting && $existing->collection_point_id === $point->id) {
                $load += $existing->totalInputKg();
            }
            if ($total > $load + 0.001) {
                $validator->errors()->add('sorted_kg', sprintf(
                    'Total input %s kg melebihi muatan %s saat ini (%s kg).',
                    number_format($total, 2, ',', '.'), $point->name, number_format($load, 2, ',', '.')
                ));
            }
        }];
    }
}
