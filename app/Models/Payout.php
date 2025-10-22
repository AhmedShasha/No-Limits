<?php

namespace App\Models;

use App\Models\Core\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = ['created_by', 'marketer_id', 'amount', 'currency', 'status', 'is_approved_before', 'payout_at', 'note', 'transaction_id', 'method'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function marketer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'marketer_id');
    }
}
