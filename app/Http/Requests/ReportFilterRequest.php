<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'period' => ['nullable', 'in:harian,mingguan,bulanan,kustom'],
            'from' => ['nullable', 'date', 'required_if:period,kustom'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }
}
