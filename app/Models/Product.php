<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_type_id',
        'name',
        'slug',
        'description',
        'base_price',
        'custom_mode',
        'image_path',
        'is_active',
        'sort_order',
    ];

    public function type()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }
    public function customMaterials()
{
    return $this->hasMany(\App\Models\ProductMaterial::class)->orderBy('sort_order');
}
}
