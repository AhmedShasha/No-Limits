<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaxRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'vat'       => ['required', 'array', 'min:0'],
            'cod_vat'   => ['required', 'array', 'min:0'],
            'vat.*'     => ['required', 'numeric', 'min:0'],
            'cod_vat.*' => ['required', 'numeric', 'min:0'],
        ];
    }
}
