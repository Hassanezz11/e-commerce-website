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
        'product_type', // normal, property, course
        'contact_phone',
        'is_active',
        'is_featured',
        // Course fields
        'course_link',
        'instructor_name',
        'duration',
        'level',
        'total_lessons',
        'certificate_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'certificate_available' => 'boolean'
    ];

    // SIMPLE 3-TYPE SYSTEM
    public function needsCart()
    {
        return $this->product_type === 'produit';
    }

    public function isContactOnly()
    {
        return $this->product_type === 'real_estate';
    }

    public function isCourse()
    {
        return $this->product_type === 'course';
    }

    // ... keep your other methods the same
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function isFavoritedBy($user)
    {
        if (!$user) return false;
        return $this->favorites()->where('user_id', $user->id)->exists();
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

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset($this->image);
        }
        return asset('images/default-product.jpg');
    }
}