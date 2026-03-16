<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteRestaurant extends Model
{
    protected $table = 'favorite_restaurant';
    public $timestamps = false;
    protected $fillable = ['user_id', 'restaurant_id'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'restaurant_id', 'id');
    }
}

