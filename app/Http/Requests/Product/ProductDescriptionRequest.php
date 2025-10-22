<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductDescriptionRequest extends FormRequest
{

    protected function getRedirectUrl() :string
    {
        return route('products.show', ['product' => $this->route('product'), 'tab' => 'description']);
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
        //
        return [
            'description'   => ['nullable', 'array', 'min:0'],
            'description.*' => ['nullable', 'string', 'min:2'],
            'name'       => ['required', 'array', 'min:1'],
            'name.*'     => ['required', 'string', 'min:2' /*new UniqueJsonRule('products', 'name')*/],
        ];
    }

}
