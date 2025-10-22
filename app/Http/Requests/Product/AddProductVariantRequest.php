<?php

namespace App\Http\Requests\Product;

use App\Models\AttributeOption;
use App\Rules\ValidateVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AddProductVariantRequest extends FormRequest
{

    protected function getRedirectUrl() :string
    {
        return route('products.show', ['product' => $this->route('product'), 'tab' => 'variant_products']);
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
        $product = $this->route('product');

        return [
            'sku'         => ['required', Rule::unique('products', 'sku')],
            'quantity'    => ['nullable', Rule::requiredIf($product->quantity_is_important), 'numeric', 'min:0'],
            'price'       => ['nullable', Rule::requiredIf($product->hasMultiplePricing()), 'array', 'min:1'],
            'price.*'     => ['required', 'array', 'min:1'],
            'price.*.*'   => ['required', 'numeric', 'min:0'],
            'parent_id'   => ['required', 'numeric', Rule::exists('products', 'id')->whereNull('parent_id')],
            'variants'    => ['required', 'array', 'min:' . $product->variants->count(), 'max:' . $product->variants->count(), new ValidateVariant($product)],
            'variants.*'  => ['required', 'numeric', Rule::exists('attribute_options', 'id')],
        ];
    }

    protected function prepareForValidation() :void
    {
        $product = $this->route('product');

        //sku = productParentId-attribute1Option-attribute2Option
        $format = $this->getChildProductSkuSchemaFormat();
        foreach ($this->variants as $attribute => $option){
             $attributeOption = AttributeOption::query()->findOrFail($option);
             $format = str_replace('attr_' . $attribute, Str::slug($attributeOption->getTranslation('name', 'en')), $format);
        }
        $this->merge([
            'parent_id' => $product->id,
            'sku'       => $product->id . '-' . $format
        ]);
    }

    protected function passedValidation()
    {
        $this->merge([
            'quantity' => 0
        ]);
    }


    private function getChildProductSkuSchemaFormat() :string
    {
        $product = $this->route('product');
        $productVariants = $product->variants()->orderByDesc('id')->get()->pluck('id')->toArray();
        return implode('-', array_map(fn($attribute) => sprintf('attr_%s', $attribute), $productVariants));
    }

}
