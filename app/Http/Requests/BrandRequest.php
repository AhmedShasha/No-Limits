<?php

namespace App\Http\Requests;


use App\Rules\UniqueRuleInsteadOfJson;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class BrandRequest extends FormRequest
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
        $brand = $this->route('brand');

        $rules = [
            'name'   => ['required', 'array', 'min:1'],
            'name.*' => ['required', 'string', 'min:2']
        ];


        if ($this->method() === Request::METHOD_PUT && $brand)
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('brands', 'name', $brand->id);
        else
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('brands', 'name');


//        if ($this->method() === Request::METHOD_PUT && $brand)
//            $rules['name.*'][] = UniqueTranslationRule::for('brands', 'name')->ignore($brand->id);
//        else
//            $rules['name.*'][] = UniqueTranslationRule::for('brands', 'name');


        return $rules;
    }
}
