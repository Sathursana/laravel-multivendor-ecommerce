<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $fillable = [
        'wishlist_id',
        'product_id',
    ];

    public function Wishlist()
    {
        return $this->belongsTo(Wishlist::class);
    }

    public function Product()
    {
        return $this->belongsTo(Product::class);
    }
}
