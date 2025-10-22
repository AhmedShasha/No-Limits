<?php

namespace App\Http\Requests;

use App\Enums\PayoutStatus;
use App\Models\Core\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PayoutRequest extends FormRequest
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
            'marketer_id'       => [Rule::requiredIf($this->isMethod(Request::METHOD_POST)), 'numeric', Rule::exists('admins', 'id')->where('role_id', Role::query()->where('name', Role::MARKETER_ROLE)->first()->id)->where('is_approved', true)],
            'method'            => ['required', 'string', 'max:200'],
            'is_confirmed'      => ['required', 'boolean'],
            'payout_at'         => ['required', 'date'],
            'amount'            => ['required', 'numeric', 'gte:0'],
            'note'              => ['nullable'],
            'currency'          => ['required', 'string'],
            'status'            => ['required', 'string', Rule::in([PayoutStatus::PENDING->value, PayoutStatus::APPROVED->value])],
        ];
    }


    protected function prepareForValidation()
    {
        $is_confirmed = $this->boolean('is_confirmed');

        $this->merge([
            'is_confirmed' => $is_confirmed,
            'currency'     => 'EGP',
            'status'       => $is_confirmed ? PayoutStatus::APPROVED->value : PayoutStatus::PENDING->value,
        ]);
    }

}
