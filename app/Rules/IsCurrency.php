<?php

namespace App\Rules;

use App\Models\Core\Currency;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IsCurrency implements ValidationRule
{
    private string $base;
    public function __construct(string $base)
    {
        $this->base = "$base.";
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $id = trim($attribute, $this->base);
        if (!Currency::query()->where('id', $id)->where('is_active', 1)->exists())
          $fail(__('validation.exists', ['attribute' => "currency $id"]));
    }
}
