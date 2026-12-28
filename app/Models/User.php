<?php

namespace App\Models;

use App\Support\ImageUploader;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'logo',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isVendor(): bool
    {
        return $this->role?->name === 'vendor';
    }

    public function isUser(): bool
    {
        return $this->role?->name === 'user';
    }

    public function canShop(): bool
    {
        return $this->isUser();
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        $first = strtoupper(substr($parts[0] ?? 'U', 0, 1));
        $last = count($parts) > 1 ? strtoupper(substr((string) end($parts), 0, 1)) : '';

        return $first.$last;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return ImageUploader::url($this->logo);
    }

    public function scopeVendors($query)
    {
        return $query->whereHas('role', function ($roleQuery) {
            $roleQuery->whereRaw('LOWER(name) = ?', ['vendor']);
        });
    }

    public function homeUrl(): string
    {
        if ($this->isAdmin()) {
            return route('admin.dashboard');
        }

        if ($this->isVendor()) {
            return route('vendor.dashboard');
        }

        return route('dashboard');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function Wishlist()
    {
        return $this->hasOne(Wishlist::class);
    }

    public function order()
    {
        return $this->hasMany(Order::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function vendorOrderItems()
    {
        return $this->hasMany(OrderItem::class, 'vendor_id');
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function reviews()
    {
        return $this->hasMany(Product_Reviews::class);
    }
}
