<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_Attributes extends Model
{
    protected $table = 'product__attributes';

    protected $fillable = [
        'product_id',
        'attribute_name',
        'attribute_value'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
