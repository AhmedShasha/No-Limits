<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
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
        $this->middleware('guest:vendor')->except('logout');
        $this->middleware('auth:vendor')->only('logout');
    }

    protected function guard()
    {
        return Auth::guard('vendor');
    }


    public function showLoginForm()
    {
        return view('frontend.pages.auth.vendor.login');
    }

    protected function authenticated(Request $request, $user)
    {
        if (auth('web')->check())
            auth('web')->logout();
    }


    public function logout(Request $request)
    {
         auth('vendor')->logout();

        if (!auth('admin')->check()){
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/');
    }

}
