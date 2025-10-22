<?php


namespace App\Repositories\AdminRepository;


use App\Models\Core\Admin;
use App\Models\Core\Role;
use Illuminate\Database\Eloquent\Collection;

class AdminRepository implements AdminRepositoryInterface
{
    public function all()
    {
        return Admin::query()->withWhereHas('role', function ($query){
            $query->where('name', '<>', 'developer');
            $query->where('name', '<>', Role::MARKETER_ROLE);
        })->get();
    }

    public function show($id)
    {
        if (is_marketer())
            return admin();

        $admin = Admin::query()
            ->withWhereHas('role', fn ($query) => $query->where('name', '<>', Role::MARKETER_ROLE))
            ->findOrFail($id);

        if (!is_developer() && $admin->role === 'developer')
            abort(403);

        return $admin;
    }

    public function store($data)
    {
        return Admin::query()->create($data);
    }

    public function update($data, $id)
    {
        $admin = Admin::query()->findOrFail($id);
        $admin->update($data);
        return $admin->fresh('role');
    }

    public function listMarketers(): Collection
    {
        return Admin::query()
            ->select('id', 'username', 'email')
            ->whereHas('role', function ($query) { $query->where('name', Role::MARKETER_ROLE);})
            ->where('is_approved', true)
            ->latest()->get();
    }
    public function destroy($id)
    {
        return auth('admin')->id() == $id ? false : Admin::query()
            ->whereHas('role', fn ($query) => $query->where('name', '<>', Role::MARKETER_ROLE))
            ->findOrFail($id)->delete();
    }

}
