<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaxRequest;
use App\Models\Core\Currency;
use App\Services\TaxService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaxController extends Controller
{
    public function __construct(private readonly TaxService $taxService)
    {
        $this->middleware('ableTo:read_tax')->only('index');
        $this->middleware('ableTo:create_tax')->only('store');
    }

    public function index() :View
    {
        $currencies = $this->taxService->index();
        return view('backend.tax.index', compact('currencies'));
    }

    public function store(TaxRequest $taxRequest) :RedirectResponse
    {
        return $this->taxService->store($taxRequest)
            ? redirect()->route('tax.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('tax.index')->with('error_message', __('backend.failed_operation'));

    }
}
