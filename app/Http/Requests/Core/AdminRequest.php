<?php

namespace App\Http\Requests\Core;

use App\Models\Core\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminRequest extends FormRequest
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
        $admin = $this->route('admin');

        $rules = [
            'username'     => ['required', 'string', 'min:2'],
            'email'        => ['required', 'email:rfc,dns', 'min:6'],
            'role_id'      => ['required', 'numeric', Rule::exists('roles', 'id')->whereNotIn('name', ['developer', Role::MARKETER_ROLE])],
            'is_approved'  => ['nullable', 'boolean'],
            'password'     => [$this->method() === Request::METHOD_POST ? 'required' : 'nullable', 'string', Password::min('8')->mixedCase()->symbols()->numbers(), 'confirmed']
        ];

        if ($this->method() === Request::METHOD_PUT && isset($admin)){
            $rules['username'][] = Rule::unique('admins', 'username')->ignore($admin);
            $rules['email'][]    = Rule::unique('admins', 'email')->ignore($admin);
        }else{
            $rules['username'][] = Rule::unique('admins', 'username');
            $rules['email'][]    = Rule::unique('admins', 'email');
        }

        return $rules;
    }


    protected function prepareForValidation()
    {
        $this->merge([
            'is_approved' => true
        ]);
    }

}

