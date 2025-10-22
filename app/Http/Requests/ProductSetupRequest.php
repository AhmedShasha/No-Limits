<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductSetupRequest extends FormRequest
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
                'sku'                   => ['required', Rule::unique('products', 'sku')],
                'type'                  => ['required', Rule::in(['simple', 'composite'])],
                'description'           => ['nullable', 'array', 'min:0'],
                'description.*'         => ['nullable', 'string'],
                'name'                  => ['required', 'array', 'min:1'],
                'name.*'                => ['required', 'string', /*new UniqueJsonRule('products', 'name')*/],
                'variants'              => ['required', 'array', 'min:1'],
                'variants.*'            => ['required', 'numeric', Rule::exists('attributes', 'id')],
                'is_visible'            => ['required', 'boolean'],
                'quantity_is_important' => ['required', 'boolean'],
                'vat'                   => ['required', 'array', 'min:1'],
                'vat.*'                 => ['required', 'array', 'min:1'],
                'vat.*.*'               => ['required', 'numeric', 'min:0', 'max:100'],
                'tags'                  => ['required', 'array', 'min:0'],
                'tags.*'                => ['required', 'numeric', Rule::exists('tags', 'id')],
                'category'              => ['required', 'numeric', Rule::exists('categories', 'id')],
                'brand'                 => ['required', 'numeric', Rule::exists('brands', 'id')],
                'quantity'              => ['nullable'],
                'parent_id'             => ['nullable'],
                'code'                  => ['required', 'string', Rule::unique('products', 'code')],
                'can_apply_coupons'     => ['nullable'],
                'is_best'               => ['nullable', 'boolean'],
                'is_new'                => ['nullable', 'boolean'],
                'is_default'            => ['nullable', 'boolean'],
                'video_url'             => ['nullable', 'string', 'url', 'max:190'],
                'feature_image'         => ['required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2000'],
        ];
    }



    protected function prepareForValidation() :void
    {
        $this->merge([
            'is_visible'            => $this->filled('is_visible') && $this->input('is_visible') === 'on',
            'quantity_is_important' => $this->filled('quantity_is_important') && $this->input('quantity_is_important') === 'on',
            'is_best'               => $this->filled('is_best') && $this->input('is_best') === 'on',
            'is_new'                => true,
            'is_default'            => true,
            'can_apply_coupons'     => true,
            'parent_id'             => null,
            'quantity'              => 0,
            'video_url'             => $this->input('video_url'),
            'code'                  => $this->generateProductCode()
        ]);
    }


    protected function passedValidation()
    {
        $this->merge([
            'quantity_is_important' => false
        ]);
    }

    private function generateProductCode() :string
    {
        $schema = '##########';
        $code = fake()->numerify($schema);

        while (Product::query()->withTrashed()->where('code', $code)->exists()){
            $code = fake()->numerify($schema);
        }

        return $code;
    }
}
