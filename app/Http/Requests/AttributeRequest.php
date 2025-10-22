<?php

namespace App\Http\Requests;

use App\Rules\UniqueRuleInsteadOfJson;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeRequest extends FormRequest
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

        $attribute = $this->route('attribute');

        $rules = [
            'code'   => ['nullable'],
            'name'   => ['required', 'array', 'min:1'],
            'name.*' => ['required', 'string', 'min:2']
        ];


        if ($this->method() === Request::METHOD_PUT && $attribute)
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('attributes', 'name', $attribute->id);
        else
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('attributes', 'name');

//
//        if ($this->method() === Request::METHOD_PUT && $attribute)
//            $rules['name.*'][] = new UniqueJsonRule('attributes', 'name', $attribute->id);
//        else
//            $rules['name.*'][] = new UniqueJsonRule('attributes', 'name');


        return $rules;
    }

    protected function prepareForValidation()
    {
        $data = $this->name;
        $data = $data['en'] ?? reset($data);
        $this->merge(['code' => str_replace(' ', '', Str::of($data)->lower()->ascii()->squish()->value())]);
    }
}
