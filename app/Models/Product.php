<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'base_price',
        'category',
        'status',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function customizationOptions()
    {
        return $this->belongsToMany(CustomizationOption::class , 'product_customizations');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
