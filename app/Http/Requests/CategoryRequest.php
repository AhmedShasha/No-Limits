<?php

namespace App\Http\Requests;

use App\Rules\UniqueRuleInsteadOfJson;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        $category = $this->route('category');

        $rules = [
            'parent_id' => ['nullable', 'numeric', Rule::exists('categories', 'id')->whereNull('parent_id')],
            'name'      => ['required', 'array', 'min:1'],
            'name.*'    => ['required', 'string', 'min:2'],
            'file'      => ['nullable', 'image', 'mimes:png,webp,jpg,jpeg', 'max:2048']
        ];


        if ($this->method() === Request::METHOD_PUT && $category)
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('categories', 'name', $category->id);
        else
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('categories', 'name');



//        if ($this->method() === Request::METHOD_PUT && $category)
//            $rules['name.*'][] = UniqueTranslationRule::for('categories', 'name')->ignore($category->id);
//        else
//            $rules['name.*'][] = UniqueTranslationRule::for('categories', 'name');


        return $rules;
    }
}
