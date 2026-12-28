<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\ImageUploader;

class Category extends Model
{
    protected $fillable = [
        'category_name',
        'image',
        'parent_id',
        'user_id',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return ImageUploader::url($this->image);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class,'parent_id');
    }

    // child categories
    public function children()
    {
        return $this->hasMany(Category::class,'parent_id');
    }

    // get only parent categories
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }
}
