<?php

namespace App\Http\Requests;

use App\Rules\IsCurrency;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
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
            'expire_at'         => ['required', 'date', 'date_format:Y-m-d', 'after:' . date('Y-m-d')],
            'products'          => ['required', 'array', 'min:1'],
            'products.*.qty'    => [Rule::when($this->isMethod('post') || empty($this->cart), ['numeric', 'min:1'])],
            'products.*.base'   => [Rule::when($this->isMethod('post') || empty($this->cart), ['numeric', Rule::exists('products', 'id')->whereNull('parent_id')->where('is_visible', true)])],
            'products.*.sub'    => ['sometimes', 'numeric', Rule::exists('products', 'id')->whereNotNull('parent_id')],
            'discount'          => ['required', 'array', 'min:1'],
            'discount.*'        => ['numeric', 'min:0', new IsCurrency('discount')],
            'tax'               => ['required', 'array', 'min:1'],
            'tax.*'             => ['numeric', 'min:0', new IsCurrency('tax')],
            'discount_type.*'   => ['required', 'string', 'in:percentage,fixed_amount'],
            'tax_type.*'        => ['required', 'string', 'in:percentage,fixed_amount'],
            'note'              => ['sometimes', 'array', 'min:1'],
            'note.*'            => ['nullable', 'string', 'min:1'],
        ];
    }


}
