<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteItem extends Model
{
    protected $table = 'favorite_item';
    public $timestamps = false;
    protected $fillable = ['user_id','store_id','product_id'];

    public function product()
    {
        return $this->belongsTo(VendorProduct::class, 'product_id', 'id');
    }
}

