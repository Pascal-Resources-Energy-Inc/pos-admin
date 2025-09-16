<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    //

     protected $fillable = ['product_id', 'variant_name', 'stock'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
