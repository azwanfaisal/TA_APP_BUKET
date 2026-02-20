<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemMaterial extends Model
{
    protected $fillable = [
        'order_item_id',
        'material_id',
        'material_name',
        'material_category',
        'unit',
        'qty',
        'unit_extra_price',
        'line_total',
    ];

    public function item()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }
}