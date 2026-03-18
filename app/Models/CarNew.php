<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarNew extends Model
{
    use HasFactory;

    protected $table = 'cars_new';

    protected $fillable = [
        'brand_id', 'model', 'year', 'fuel_type', 'horsepower',
        'price', 'description', 'consumption', 'torque', 'transmission',
        'doors', 'seats', 'trunk_volume', 'color', 'mileage',
        'warranty_years', 'options', 'main_image', 'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class, 'car_new_id')->orderBy('order');
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' €';
    }
}
