<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TranslationRequest extends FormRequest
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
            'locale' => ['required', Rule::exists('languages', 'code')->where('is_active',1)],
            'group'  => ['required', 'string', 'min:2'],
            'key'    => ['required', 'string', 'min:2'],
            'value'  => [Rule::requiredIf($this->method() === Request::METHOD_POST), 'string', 'min:1'],
        ];
    }
}
