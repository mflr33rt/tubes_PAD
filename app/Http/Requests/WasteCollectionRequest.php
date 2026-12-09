<?php

namespace App\Http\Requests;

use App\Models\CollectionPoint;
use App\Models\WasteCollection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi pengumpulan: berat > 0, sumber & TPS aktif, dan muatan TPS tidak melebihi kapasitas.
 */
class WasteCollectionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'source_id' => ['required', 'integer', Rule::exists('sources', 'id')->where('active', true)],
            'collection_point_id' => ['required', 'integer', Rule::exists('collection_points', 'id')->where('active', true)],
            'waste_category_id' => ['required', 'integer', 'exists:waste_categories,id'],
            'weight_kg' => ['required', 'numeric', 'gt:0', 'max:5000'],
            'collected_at' => ['required', 'date', 'before_or_equal:now'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->hasAny(['collection_point_id', 'weight_kg'])) {
                return;
            }
            $point = CollectionPoint::find($this->integer('collection_point_id'));
            $remaining = $point->remainingKg();

            // Saat mengubah data di TPS yang sama, berat lama dikembalikan dulu ke sisa kapasitas.
            $existing = $this->route('collection');
            if ($existing instanceof WasteCollection && $existing->collection_point_id === $point->id) {
                $remaining += $existing->weight_kg;
            }

            if ((float) $this->input('weight_kg') > $remaining) {
                $validator->errors()->add('weight_kg', sprintf(
                    'Berat melebihi sisa kapasitas %s (%s kg tersisa). Lakukan pemilahan dulu atau pilih TPS lain.',
                    $point->name, number_format(max(0, $remaining), 2, ',', '.')
                ));
            }
        }];
    }
}
