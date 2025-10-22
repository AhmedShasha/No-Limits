<?php

namespace App\Http\Requests\Core;

use App\Models\Core\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($role = $this->route('role')){
            return $role->name != Role::MARKETER_ROLE;
        }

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
            'name' => ['required', 'string', 'min:2', is_update()
                ? Rule::unique('roles', 'name')->ignore($this->route('role'))
                : Rule::unique('roles', 'name')
            ],
            'permissions'   => ['required', 'array', 'min:1'],
            'permissions.*' => ['numeric', Rule::exists('permissions', 'id')]
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('validation.attributes.role_name'),
        ];
    }


}
