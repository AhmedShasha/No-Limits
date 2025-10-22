<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommissionController extends Controller
{
    public function __construct(private readonly CommissionService $commissionService)
    {
        $this->middleware('ableTo:read_commission')->only('index');
    }

    public function index(Request $request) :View
    {
        $commissions = $this->commissionService->index($request);

        return view('backend.commissions.index', compact('commissions'));
    }

}
