<?php


namespace App\Services;


use App\Enums\PayoutStatus;
use App\Models\Payout;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class payoutService
{

    public function listAllPayouts($request, $isMarketer): LengthAwarePaginator
    {
        if ($isMarketer){
            return Payout::query()->with('user')
                ->where('marketer_id', $request->user()->id)
                ->where('is_approved_before', 1)
                ->whereNot('status', PayoutStatus::PENDING->value)
                ->latest()->paginate();
        }


        return Payout::query()->with('user', 'marketer')
            ->when($request->filled('search'), function ($query) use ($request){
              $query->whereHas('marketer', fn($q) =>
              $q->where('username', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%')
                  ->orWhere('phone', 'like', '%'.$request->search.'%'));
            })->latest()->paginate();
    }

    public function addNewPayout($request): ?Model
    {
        try {
            return Payout::query()->create([
                'marketer_id'         => $request->marketer_id,
                'method'              => $request->method,
                'payout_at'           => $request->payout_at,
                'amount'              => $request->amount,
                'note'                => $request->note,
                'currency'            => $request->currency,
                'created_by'          => auth()->user()->id,
                'status'              => $request->status,
                'is_approved_before'  => $request->is_confirmed
            ]);

        }catch (\Exception $exception){
            Log::error($exception->getMessage());

            return null;
        }
    }
    public function updatePayout($request, $payout): bool
    {
        return $payout->update([
            'method'             => $request->method,
            'payout_at'          => $request->payout_at,
            'amount'             => $request->amount,
            'note'               => $request->note,
            'status'             => $request->status,
            'created_by'         => auth()->user()->id,
            'is_approved_before' => $request->is_confirmed
        ]);
    }

    public function delete($payout)
    {
        if ($payout->status == PayoutStatus::REJECTED->value){
            return false;
        }

        return $payout->update([
            'status' => PayoutStatus::REJECTED->value
        ]);
    }
}
