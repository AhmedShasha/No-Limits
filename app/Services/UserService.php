<?php


namespace App\Services;


use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class UserService
{
    public function index($request) :LengthAwarePaginator
    {
        $sort = Str::lower($request->input('sort', 'desc'));
        $search = $request->search;
        return User::query()->when($request->filled('search'), function ($query) use ($search){
                $query->where('name', 'like', "%$search%")->orWhere('phone', $search)->orWhere('email', $search);
            })->latest()->paginate(setting('pagination', 10));
    }
    public function delete($user)
    {
        return $user->delete();
    }

}
