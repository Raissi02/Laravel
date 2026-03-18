<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarImage extends Model
{
    protected $fillable = ['car_new_id', 'path', 'order'];

    public function car()
    {
        return $this->belongsTo(CarNew::class, 'car_new_id');
    }
}
