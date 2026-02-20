<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'category',
        'unit',
        'stock_qty',
        'low_stock_threshold',
        'cost_price',
        'is_active',
        'sort_order',
    ];
    public function productRules()
{
    return $this->hasMany(\App\Models\ProductMaterial::class);
}
}
