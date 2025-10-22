<?php

namespace App\Http\Requests\Product;

use App\Models\AttributeOption;
use App\Rules\ValidateVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductVariantsRequest extends FormRequest
{
    protected function getRedirectUrl() :string
    {
        $product = $this->route('product');

        return route('products.show', ['product' => $product->parent_id, 'tab' => 'variant_products']);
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

        $childProduct = $this->route('product');

        return [
            'sku'         => ['required', Rule::unique('products', 'sku')->ignore($childProduct->id)],
            //'quantity'    => ['nullable', Rule::requiredIf($childProduct->parentProduct->quantity_is_important), 'numeric', 'min:0'],
            'price'       => ['nullable', Rule::requiredIf($childProduct->parentProduct->hasMultiplePricing()), 'array', 'min:1'],
            'price.*'     => ['required', 'array', 'min:1'],
            'price.*.*'   => ['required', 'numeric', 'min:0'],
            'variants'    => ['required', 'array', 'min:' . $childProduct->parentProduct->variants->count(), 'max:' . $childProduct->parentProduct->variants->count(), new ValidateVariant($childProduct)],
            'variants.*'  => ['required', 'numeric', Rule::exists('attribute_options', 'id')],
        ];
    }

    protected function prepareForValidation() :void
    {
        $childProduct = $this->route('product');

        $format = $this->getChildProductSkuSchemaFormat();
        foreach ($this->variants as $attribute => $option){
            $attributeOption = AttributeOption::query()->findOrFail($option);
            $format = str_replace('attr_' . $attribute, Str::slug($attributeOption->getTranslation('name', 'en')), $format);
        }
        $this->merge([
            'sku'       => $childProduct->parent_id . '-' . $format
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
        $childProduct = $this->route('product');
        $productVariants = $childProduct->parentProduct->variants()->orderByDesc('id')->get()->pluck('id')->toArray();
        return implode('-', array_map(fn($attribute) => sprintf('attr_%s', $attribute), $productVariants));
    }


}
