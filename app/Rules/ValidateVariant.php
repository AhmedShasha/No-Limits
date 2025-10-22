<?php

namespace App\Rules;

use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidateVariant implements ValidationRule
{

    public function __construct(private readonly Product $product){}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        foreach ($value ?? [] as $attributeId => $optionId){
            if(!(Attribute::query()->where('id', $attributeId)->exists() &&
                 AttributeOption::query()->where('attribute_id', $attributeId)->where('id', $optionId)->exists()))
                $fail(__('validation.exists'));
         }
    }
}
