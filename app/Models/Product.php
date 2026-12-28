<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Support\ImageUploader;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'price',
        'category_id',
        'user_id',
        'stock_quantity',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return ImageUploader::url($this->image);
    }

    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attributes()
    {
        return $this->hasMany(Product_Attributes::class, 'product_id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function CartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function OrderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function WishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Product_Reviews::class);
    }
}
