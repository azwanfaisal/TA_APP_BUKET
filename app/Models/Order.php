<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'customer_id',
        'channel',
        'status',
        'subtotal',
        'discount',
        'total',
        'paid_amount',
        'payment_status',
        'notes',
    ];

    /* ================= RELATION ================= */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /* ================= HELPER ================= */

    public function updatePaymentStatus()
    {
        if ($this->paid_amount <= 0) {
            $this->payment_status = 'unpaid';
        } elseif ($this->paid_amount < $this->total) {
            $this->payment_status = 'partial';
        } else {
            $this->payment_status = 'paid';
            $this->status = 'paid';
        }

        $this->save();
    }
}