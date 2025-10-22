<?php

namespace App\Rules;

use App\Models\Attribute;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IsHexaCode implements ValidationRule
{
    public function __construct(private $attribute){}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
       $attributeName = Attribute::query()->find($this->attribute);
       if (is_color_attribute($attributeName) && $attribute === 'name.en'){
           if (!preg_match('/^[a-f0-9]{3,6}$/i', $value)){
               $fail(__('backend.invalid_color_format_it_must_be_valid_hexa_code'));
           }
       }
    }
}
