<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlashSaleRequest extends FormRequest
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
            'start'             => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:' . date('Y-m-d')],
            'end'               => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:' . date('Y-m-d')],
            'products'          => ['required', 'array', 'min:1'],
            'products.*.base'   => ['numeric', Rule::exists('products', 'id')->whereNull('parent_id')->where('is_visible', true)],
            'is_active'         => ['nullable', 'boolean'],
            'discount_amount'   => ['required', 'numeric', 'min:1', 'max:100'],
        ];
    }


    protected function prepareForValidation()
    {
        $this->merge([
            'is_active' => $this->boolean('is_active') && Carbon::parse($this->end)->greaterThanOrEqualTo(Carbon::parse($this->start))
        ]);
    }

}
