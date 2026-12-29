<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $guarded = []; // cam cac cot trong mang nay duoc gan hang loat
    // protected $fillable thi chi cho pphep cac truong trong nay khoi tao hang loat
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}