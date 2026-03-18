<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarUsed extends Model
{
    use HasFactory;

    protected $table = 'cars_used';

    protected $fillable = [
        'user_id', 'brand_id', 'model', 'year', 'mileage',
        'price', 'fuel_type', 'description', 'city', 'phone',
        'seller_name', 'status', 'main_image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' €';
    }

    public function getFormattedMileageAttribute(): string
    {
        return number_format($this->mileage, 0, ',', ' ') . ' km';
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
