<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Core\Vendor;
use App\Providers\RouteServiceProvider;
use App\Rules\GoogleRecaptchaVerification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;


    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::WEBSITE;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:vendor');
    }

    protected function registered(Request $request, $user)
    {
        if (auth('web')->check())
            auth('web')->logout();
    }
    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'recaptcha' => ['required', new GoogleRecaptchaVerification()],
            'full_name' => ['required', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', Rule::unique('vendors', 'phone')],
            'email'     => ['required', 'string', 'email:rfc,dns', 'max:255', Rule::unique('vendors', 'email')],
            'code'      => ['required', 'string', Rule::unique('vendors', 'code')],
            'password'  => ['required', 'string', Password::min(8)->uncompromised()->mixedCase()->numbers()->symbols()],
        ]);
    }


    /**
     * @param array $data
     * @return Vendor|Model
     */
    protected function create(array $data) :Vendor|Model
    {
        return Vendor::query()->create([
            'name'  => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'code'  => $data['code'],
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);
    }

    protected function guard()
    {
        return Auth::guard('vendor');
    }

    public function showRegistrationForm()
    {
        return view('frontend.pages.auth.vendor.register');
    }

}
