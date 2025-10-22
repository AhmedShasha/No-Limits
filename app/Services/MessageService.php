<?php


namespace App\Services;


use App\Models\Message;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class MessageService
{
    public function index($request) :LengthAwarePaginator
    {
        $sort = Str::lower($request->input('sort', 'desc'));
        $search = $request->search;
        return Message::query()->when($request->filled('search'), function ($query) use ($search){
                $query->where('name', 'like', "%$search%")->orWhere('phone', $search)->orWhere('email', $search);
            })->orderBy('created_at', $sort === 'latest' ? 'desc' : 'asc')->paginate(setting('pagination'));
    }

    public function delete($message)
    {
        return $message->delete();
    }
}
