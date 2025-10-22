<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Services\MessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessagesController extends Controller
{
    public function __construct(private readonly MessageService $messageService)
    {
        $this->middleware('ableTo:read_message')->only('index');
        $this->middleware('ableTo:delete_message')->only('destroy');
    }

    public function index(Request $request) :View
    {
        $messages = $this->messageService->index($request);
        return view('backend.messages.index', compact('messages'));
    }

    public function destroy(Message $message) :RedirectResponse
    {
        return $this->messageService->delete($message)
            ? redirect()->route('messages.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('messages.index')->with('error_message', __('backend.failed_operation'));

    }
}
