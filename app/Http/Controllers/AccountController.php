<?php

namespace App\Http\Controllers;

use App\Models\Core\Country;
use App\Models\Core\Vendor;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web,vendor');
    }

    public function index(Request $request) :View
    {
        $me = $request->user();
        if (get_class($me) === Vendor::class)
            $me = $me->fresh('media');

        $orders = Order::query()
            ->with('orderable', 'payment', 'items.product.parentProduct')
            ->withCount('items')
            ->where('orderable_type', get_class($me))
            ->where('orderable_id', $me->id)
            ->latest()
            ->paginate(5);


        $countries = Country::query()->where('is_active', 1)->get();

        return view('frontend.pages.account', compact('me', 'orders', 'countries'));
    }


    public function update(Request $request) :RedirectResponse
    {
        $rules = [
            'name'   => ['required', 'string', 'min:3'],
            'email'  => ['required', 'email:dns,rfc', 'min:3'],
            'phone'  => ['required', 'numeric']
        ];

        if ($request->filled('old_password')){
            $rules = array_merge($rules, [
               'old_password' => ['required', 'string', 'min:8'],
               'password'     => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }

        $request->validate($rules);

        $user = $request->user();
        $validatedData = $request->only('name', 'email', 'phone');

        if ($request->filled('old_password')){
            if (Hash::check($request->old_password, $user->password)){
                $validatedData['password'] = Hash::make($request->password);
            }else{
                return redirect()->back()->withInput()
                    ->withErrors(['old_password' => __('frontend.incorrect_password')])
                    ->with('error', __('frontend.failed_operation'));
            }
        }


        $status = $user->update($validatedData);

        return $status
            ? back()->with('success', __('frontend.success_operation'))
            : back()->with('error', __('frontend.failed_operation'));
    }

    public function updateAddress(Request $request) :RedirectResponse
    {
        $user = $request->user();

        $data = [
            'country'  => $request->country  ?? '',
            'city'     => $request->city     ?? '',
            'address1' => $request->address1 ?? '',
            'address2' => $request->address2 ?? '',
            'phone'    => $request->phone    ?? '',
        ];

        $status = $user->update([
            'shipping' => json_encode($data)
        ]);

        return $status
            ? back()->with('success', __('frontend.success_operation'))
            : back()->with('error', __('frontend.failed_operation'));
    }

}
