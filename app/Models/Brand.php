<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'country', 'logo', 'color'];

    public function carsNew()
    {
        return $this->hasMany(CarNew::class);
    }

    public function carsUsed()
    {
        return $this->hasMany(CarUsed::class);
    }

    public function getModelsCountAttribute(): int
    {
        return $this->carsNew()->count();
    }
}
