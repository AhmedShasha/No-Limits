<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductBaseRequest extends FormRequest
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
        $product = $this->route()->parameter('product');
        return [
            'sku'                   => ['required', Rule::unique('products', 'sku')->ignore($product->id)],
            'type'                  => ['required', Rule::in(['simple', 'composite'])],
            'variants'              => ['required', 'array', 'min:1'],
            'variants.*'            => ['required', 'numeric', Rule::exists('attributes', 'id')],
            'quantity_is_important' => ['required', 'boolean'],
            'is_visible'            => ['required', 'boolean'],
            'tags'                  => ['required', 'array', 'min:0'],
            'tags.*'                => ['required', 'numeric', Rule::exists('tags', 'id')],
            'category'              => ['required', 'numeric', Rule::exists('categories', 'id')],
            'brand'                 => ['required', 'numeric', Rule::exists('brands', 'id')],
            'can_apply_coupons'     => ['nullable'],
            'is_best'               => ['nullable', 'boolean'],
            'is_new'                => ['nullable', 'boolean'],
            'is_out_of_stock'       => ['nullable', 'boolean'],
            'is_default'            => ['nullable', 'boolean'],
            'video_url'             => ['nullable', 'string', 'url', 'max:190'],
            'feature_image'         => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2000'],
        ];
    }

    protected function prepareForValidation() :void
    {
        $this->merge([
            'is_visible'            => $this->filled('is_visible') && $this->input('is_visible') === 'on',
            'quantity_is_important' => $this->filled('quantity_is_important') && $this->input('quantity_is_important') === 'on',
            'is_best'               => $this->filled('is_best') && $this->input('is_best') === 'on',
            'is_out_of_stock'       => $this->boolean('is_out_of_stock'),
            'is_new'                => true,
            'is_default'            => true,
            'can_apply_coupons'     => true,
            'video_url'             => $this->input('video_url'),
        ]);
    }

}
