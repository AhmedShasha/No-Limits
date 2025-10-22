<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductTaxesRequest extends FormRequest
{

    protected function getRedirectUrl() :string
    {
        return route('products.show', ['product' => $this->route('product'), 'tab' => 'taxes']);
    }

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
            'vat'       => ['required', 'array', 'min:1'],
            'vat.*'     => ['required', 'array', 'min:1'],
            'vat.*.*'   => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
