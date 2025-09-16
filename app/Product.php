<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
     protected $fillable = ['name', 'sku', 'price', 'stock', 'has_variants'];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
