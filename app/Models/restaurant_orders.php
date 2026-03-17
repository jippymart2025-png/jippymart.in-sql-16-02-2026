<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class restaurant_orders extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $incrementing = false; // very important for non-auto-incrementing IDs
    protected $table = 'restaurant_orders';
    protected $guarded = [];


}
