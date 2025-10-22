<?php

namespace App\Http\Controllers\Core\Backend;

use App\Services\Core\AdminService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Core\AdminRequest;
use App\Services\Core\RoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    private AdminService $adminService;
    private RoleService $roleService;

    public function __construct(AdminService $adminService, RoleService $roleService)
    {
        $this->middleware('ableTo:read_admin'  )->only('index', 'show');
        $this->middleware('ableTo:create_admin')->only('create', 'store');
        $this->middleware('ableTo:update_admin')->only('edit', 'update');
        $this->middleware('ableTo:delete_admin')->only('destroy');

        $this->adminService = $adminService;
        $this->roleService = $roleService;
    }

    public function index()
    {
        $admins = $this->adminService->getAllAdmins();
        return view('backend.admin.index', compact('admins'));
    }

    public function create()
    {
        $roles = $this->roleService->getAllRoles();
        return view('backend.admin.create', compact('roles'));
    }

    public function store(AdminRequest $request)
    {
        $admin = $this->adminService->storeNewAdmin($request);

        return $admin
            ? redirect()->route('admin.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('admin.index')->with('error_message', __('backend.failed_operation'));

    }

    public function show($id)
    {
        $admin = $this->adminService->getAdminById($id);
        return view('backend.admin.show', compact('admin'));
    }

    public function edit($id)
    {
        $admin = $this->adminService->getAdminById($id);
        $roles = $this->roleService->getAllRoles();
        return view('backend.admin.edit', compact('admin', 'roles'));
    }

    public function showProfile(Request $request): View
    {
        $admin = $request->user();

        return view('backend.admin.edit-profile', compact('admin'));
    }
    public function updateProfile(Request $request)
    {
        $authUser = $request->user('admin');

        $request->validate([
            'username'     => ['required', 'string', 'min:2', 'max:255', Rule::unique('admins', 'username')->ignore($authUser->id)],
            'email'        => ['required', 'email:rfc,dns', 'min:6'],
            'password'     => ['nullable', 'string', Password::min('8')->mixedCase()->symbols()->numbers(), 'confirmed']
        ]);

        $validatedData = [
            'username' => $request->username,
            'email'    => $request->email,
        ];

        if ($request->has('password')) {
            $validatedData['password'] = Hash::make($request->password);
        }

        $authUser->update($validatedData);

        return redirect()->route('admin.profile')->with('success_message', __('backend.success_update'));
    }
    public function update(AdminRequest $request, $id)
    {
        $admin = $this->adminService->updateAdmin($request, $id);

        if ($admin->id == auth('admin')->id())
            auth('admin')->loginUsingId($admin->id);
        return $admin
            ? redirect()->route('admin.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('admin.index')->with('error_message', __('backend.failed_operation'));
    }

    public function destroy($id)
    {
        return $this->adminService->deleteAdmin($id)
            ? redirect()->route('admin.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('admin.index')->with('error_message', __('backend.failed_operation'));

    }
}
