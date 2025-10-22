<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductVideoRequest extends FormRequest
{

    protected function getRedirectUrl() :string
    {
        $product = $this->route('product');

        return route('products.show', ['product' => $product->id, 'tab' => 'videos']);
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
            'urls'        => ['sometimes', 'array', 'min:0'],
            'urls.*'      => ['required', 'array', 'min:0'],
            'urls.*.link' => ['required', 'url'],
        ];
    }
}
