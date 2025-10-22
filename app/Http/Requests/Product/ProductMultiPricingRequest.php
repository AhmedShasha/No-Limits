<?php

namespace App\Http\Requests\Product;

use App\Rules\ValidateCustomPrice;
use Illuminate\Foundation\Http\FormRequest;

class ProductMultiPricingRequest extends FormRequest
{

    protected function getRedirectUrl() :string
    {
        return route('products.show', ['product' => $this->route('product'), 'tab' => 'custom_pricing']);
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
            'prices'   => ['required', 'array', 'min:0'],
            'prices.*' => ['required', 'array', 'min:2', 'max:2'],
            'prices.*.custom_quantity'  => ['sometimes', new ValidateCustomPrice()],
            'prices.*.custom_impact'    => ['sometimes', new ValidateCustomPrice()],
        ];
    }

}
