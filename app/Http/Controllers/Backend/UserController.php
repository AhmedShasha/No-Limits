<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService)
    {
        $this->middleware('ableTo:read_user')->only('index');
        $this->middleware('ableTo:delete_user')->only('destroy');
    }

    public function index(Request $request) :View
    {
        $users = $this->userService->index($request);
        return view('backend.users.index', compact('users'));
    }

    public function destroy(User $user) :RedirectResponse
    {
        return $this->userService->delete($user)
            ? redirect()->route('users.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('users.index')->with('error_message', __('backend.failed_operation'));

    }
}
