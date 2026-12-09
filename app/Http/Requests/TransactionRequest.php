<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Vendor;
use App\Models\WasteCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi transaksi: hanya vendor berizin, dan limbah B3 tidak boleh diperjualbelikan.
 */
class TransactionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'waste_category_id' => ['required', 'integer', 'exists:waste_categories,id'],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'weight_kg' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'transacted_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $vendor = Vendor::find($this->integer('vendor_id'));
            if ($vendor && ! $vendor->licensed) {
                $validator->errors()->add('vendor_id', "{$vendor->name} belum memiliki izin, transaksi tidak dapat dicatat.");
            }
            $category = WasteCategory::find($this->integer('waste_category_id'));
            if ($category && $category->is_hazardous) {
                $validator->errors()->add('waste_category_id', 'Limbah B3 tidak boleh diperjualbelikan; serahkan ke pengelola limbah B3 resmi.');
            }
        }];
    }
}
