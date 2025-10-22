<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['payment_id', 'transaction_id', 'invoice_id', 'invoice_url', 'order_id', 'amount', 'status', 'payment_method'];

    public function order() :BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function paymentStatus($key = 'name')
    {
        return payment_status()[$this->status][$key];
    }

    public function paymentMethod($key = 'name')
    {
        return payment_methods()[$this->payment_method][$key];
    }


}
