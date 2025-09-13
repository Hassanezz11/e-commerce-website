<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'quantity',
        'category_id',
        'product_type', // Added product_type field for different product categories
        'contact_phone', // Added contact_phone for non-cart products
        'is_active',
        'is_featured' // Added is_featured to fillable fields
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean' // Added is_featured to casts
    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function isFavoritedBy($user)
    {
        if (!$user) return false;
        return $this->favorites()->where('user_id', $user->id)->exists();
    }

    public function needsCart()
    {
        return $this->product_type === 'produit'; // Updated to use 'produit' instead of specific categories
    }

    public function isContactOnly()
    {
        return in_array($this->product_type, ['car', 'house', 'land', 'real_estate']);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
