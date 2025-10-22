<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductComparisonTableRequest extends FormRequest
{
    protected function getRedirectUrl() :string
    {
        return route('products.show', ['product' => $this->route('product'), 'tab' => 'comparison_table']);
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
            'comparisons'           => ['nullable', 'array', 'min:0'],
            'comparisons.*'         => ['required', 'array'],
            'comparisons.*.*'       => ['sometimes'],
        ];
    }
}
