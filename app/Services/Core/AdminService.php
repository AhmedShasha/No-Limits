<?php


namespace App\Services\Core;


use App\Repositories\AdminRepository\AdminRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class AdminService
{

    private AdminRepository $adminRepository;

    public function __construct(AdminRepository $adminRepository)
    {
        $this->adminRepository = $adminRepository;
    }

    public function getAllAdmins()
    {
        return $this->adminRepository->all();
    }

    public function listMarketers(): Collection
    {
        return $this->adminRepository->listMarketers();
    }

    public function getAdminById($adminId)
    {
        return $this->adminRepository->show($adminId);
    }

    public function updateAdmin($request, $adminId)
    {
        $data = $request->only('email', 'username', 'role_id');
        if ($request->filled('password') && $adminId == auth('admin')->id())
            $data['password'] = Hash::make($request->password);

        return $this->adminRepository->update($data, $adminId);
    }

    public function storeNewAdmin($request)
    {
        return $this->adminRepository->store([
         'password' => Hash::make($request->password),
         ...$request->only('username', 'email', 'role_id')
        ]);
    }

    public function deleteAdmin($adminId)
    {
        return $this->adminRepository->destroy($adminId);
    }
}
