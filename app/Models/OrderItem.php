<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_type_name',
        'custom_mode',
        'qty',
        'unit_price',
        'custom_total',
        'line_total',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function materials()
    {
        return $this->hasMany(OrderItemMaterial::class);
    }
}