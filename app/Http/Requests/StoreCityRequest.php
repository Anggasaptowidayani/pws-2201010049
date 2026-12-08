<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $r = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
        'province_id' => [$r, 'integer', Rule::exists('provinces', 'id')->whereNull('deleted_at')],
        'code'        => [$r, 'string', 'max:10', Rule::unique('cities', 'code')->ignore($this->route('city'))],
        'name'        => [$r, 'string', 'max:100'],
        ];
    }
}