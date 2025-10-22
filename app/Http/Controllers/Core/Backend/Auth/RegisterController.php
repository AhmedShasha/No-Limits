<?php

namespace App\Http\Controllers\Core\Backend\Auth;

use App\Http\Controllers\Controller;
use App\Models\Core\Admin;
use App\Models\Core\Role;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    public function showRegistrationForm()
    {
        return view('backend.auth.register');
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\Core\Admin
     */
    protected function create(array $data)
    {
        $role = Role::query()->where('name', Role::MARKETER_ROLE)->firstOrFail();

        return Admin::create([
            'username'    => 'marketer-' . str($data['name'])->slug()->append('-' . Str::random(7))->lower()->toString(),
            'email'       => $data['email'],
            'role_id'     => $role->id,
            'is_approved' => false,
            'password'    => Hash::make($data['password']),
        ]);
    }
}
