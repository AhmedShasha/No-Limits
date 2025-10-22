<?php

namespace App\Http\Requests;

use App\Models\Attribute;
use App\Rules\IsHexaCode;
use App\Rules\UniqueJsonRule;
use App\Rules\UniqueRuleInsteadOfJson;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class AttributeOptionRequest extends FormRequest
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
        $option = $this->route('attribute_option');

        $rules = [
            'attribute_id'   => ['required', 'numeric', Rule::exists('attributes', 'id')->whereNot('code', no_attribute())],
            'name'           => ['required', 'array', 'min:1'],
            'name.*'         => ['required', 'string', 'min:1', new IsHexaCode($this->attribute_id)]
        ];


        if ($this->method() === Request::METHOD_PUT && $option)
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('attribute_options', 'name', $option->id, [['attribute_id', $this->attribute_id]]);
        else
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('attribute_options', 'name', null, [['attribute_id', $this->attribute_id]]);



//        if ($this->method() === Request::METHOD_PUT && $option)
//            $rules['name.*'][] = new UniqueJsonRule('attribute_options', 'name', $option->id);
//        else
//            $rules['name.*'][] = new UniqueJsonRule('attribute_options', 'name');
//

        return $rules;
    }


    protected function prepareForValidation()
    {
        $attribute = Attribute::query()->find($this->attribute_id);
        $data = $this->name;
        $data['en'] = is_color_attribute($attribute) ? trim($this->name['en'],'#') : $this->name['en'];
        $this->merge(['name' => $data]);
    }

}
