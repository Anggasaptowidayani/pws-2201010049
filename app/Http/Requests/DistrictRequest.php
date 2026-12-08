<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // PUT wajib lengkap, PATCH boleh sebagian
        $r = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'city_id' => [
                $r, 'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $r, 'string', 'max:10',
                Rule::unique('districts', 'code')->ignore($this->route('district')),
            ],
            'name' => [$r, 'string', 'max:100'],
        ];
    }
}