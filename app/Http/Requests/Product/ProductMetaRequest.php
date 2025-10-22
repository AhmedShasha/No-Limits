<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductMetaRequest extends FormRequest
{

    protected function getRedirectUrl() :string
    {
        return route('products.show', ['product' => $this->route('product'), 'tab' => 'meta']);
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
            'meta_title'       => ['required', 'string', 'min:2'],
            'meta_description' => ['required', 'string', 'min:2'],
            'meta_keywords'    => ['required', 'array' , 'min:1'],
            'meta_keywords.*'  => ['required', 'string', 'min:2'],
        ];
    }
}
