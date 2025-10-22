<?php

namespace App\Http\Requests;


use App\Rules\UniqueRuleInsteadOfJson;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class TagRequest extends FormRequest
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
        $tag = $this->route('tag');

        $rules = [
            'name'   => ['required', 'array', 'min:1'],
            'name.*' => ['required', 'string', 'min:2']
        ];

        if ($this->method() === Request::METHOD_PUT && $tag)
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('tags', 'name', $tag->id);
        else
            $rules['name.*'][] = new UniqueRuleInsteadOfJson('tags', 'name');




        // if ($this->method() === Request::METHOD_PUT && $tag)
        //     $rules['name.*'][] = UniqueTranslationRule::for('tags', 'name')->ignore($tag->id);
        // else
        //     $rules['name.*'][] = UniqueTranslationRule::for('tags', 'name');


        return $rules;
    }
}
