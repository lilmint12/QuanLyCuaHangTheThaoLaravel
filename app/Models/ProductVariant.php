<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stockImports()
    {
        return $this->hasMany(StockImport::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
