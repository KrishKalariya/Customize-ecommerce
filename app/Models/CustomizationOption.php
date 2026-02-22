<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomizationOption extends Model
{
    protected $fillable = ['name', 'type', 'values', 'price_modifier'];

    protected function casts(): array
    {
        return [
            'values' => 'array',
            'price_modifier' => 'decimal:2',
        ];
    }

    public function products()
    {
        return $this->belongsToMany(Product::class , 'product_customizations');
    }
}
