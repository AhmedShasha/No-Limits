<?php

namespace App\Http\Requests;

use App\Models\Core\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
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
        $coupon = $this->route('coupon');

        if ($this->user()->isMarketer)
            return [
                'code' => ['required', 'min:2', 'string', Rule::unique('coupons', 'code')->ignore($coupon?->id, 'id')],
            ];

        return [
            'code'              => ['required', 'min:2', 'max:12', 'string', Rule::when(!$coupon && $this->isMethod(Request::METHOD_POST), [Rule::unique('coupons', 'code')], [Rule::unique('coupons', 'code')->ignore($coupon?->id, 'id')])],
            'expires_at'        => ['required', 'date', 'date_format:Y-m-d', Rule::when($coupon, [], ['after_or_equal:' . date('Y-m-d')])],
            'products'          => ['nullable', 'array', 'min:0'],
            'categories'        => ['nullable', 'array', 'min:0'],
            'products.*.base'   => ['numeric', Rule::exists('products', 'id')->whereNull('parent_id')],
            'marketer_id'       => ['nullable', 'numeric', Rule::exists('admins', 'id')->where('role_id', Role::query()->where('name', Role::MARKETER_ROLE)->first()->id)->where('is_approved', true)],
            'categories.*.base' => ['numeric', Rule::exists('categories', 'id')->whereNotNull('parent_id')],
            'is_active'         => ['nullable', 'boolean'],
            'coupon_discount'   => ['required', 'numeric', 'gt:0', Rule::when($this->discount_type === 'percentage', ['max:100'])],
            'discount_type'     => ['required', 'string', 'in:fixed,percentage'],
            'usage_limit'       => ['required', 'numeric', 'gte:1'],
            'marketer_commission'   => ['required', 'numeric', 'gte:0', 'max:100'],
            'apply_with_flash_sale' => ['nullable', 'boolean'],
        ];
    }


    protected function prepareForValidation()
    {
        $this->merge([
            'apply_with_flash_sale'    => $this->boolean('apply_with_flash_sale'),
            'is_active'                => $this->boolean('is_active'),
            'marketer_id'              => $this->integer('marketer_id') === 0 ? null : $this->marketer_id,
            'marketer_commission'      => $this->integer('marketer_id') === 0 ? 0 : $this->marketer_commission,
        ]);
    }

}
