<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount',
        'method',
        'paid_at',
        'reference',
        'notes',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}