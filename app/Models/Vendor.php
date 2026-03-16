<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $table = 'vendors';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'title',
        'walletAmount',
        'latitude',
        'longitude',
        'phonenumber',
        'description',
        'reviewsCount',
        'categoryPhoto',
        'zoneID',
        'photos',
        'photo',
        'createdAt',
        'location',
        'isOpen',
        'author',
        'vType',
        'adminCommission',
        'best',
        'gst',
        'publish',
        'working_hours',
        'restaurant_slug',
        'zone_slug',
    ];

    /**
     * Attributes that should not be exposed in API JSON responses.
     * We hide precise contact/location details by default.
     */
    protected $hidden = [
        'phonenumber',
        'subscriptionPlanId',
        'specialDiscountEnable',
        'workingHours',
        'specialDiscounts',
        'openDineTime',
        'closeDineTime',
        'enabledDiveInFuture',
        'DeliveryCharge',
        'isSelfDelivery',
        'hidephotos',
        'reststatus',
        'best',
        'gst',
        'publish',
        'working_hours',
        'walletAmount',
        'bill_status',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'reviewsCount' => 'float',
        'reviewsSum' => 'float',
        'isOpen' => 'boolean',
        'specialDiscountEnable' => 'boolean',
        'enabledDiveInFuture' => 'boolean',
        'DeliveryCharge' => 'boolean',
        'isSelfDelivery' => 'boolean',
        'hidephotos' => 'boolean',
        'reststatus' => 'boolean',
        'best' => 'boolean',
        'gst' => 'boolean',
        'publish' => 'boolean',
        'working_hours' => 'array',
    ];

    public function payouts()
    {
        return $this->hasMany(Payout::class, 'vendorID', 'id');
    }

    public function users()
    {
        return $this->hasMany(AppUser::class, 'vendorID', 'id');
    }

    public function drivers()
    {
        return User::where('role', 'driver')
            ->whereColumn('users.zoneId', 'vendors.zoneId');
    }

    /**
     * Scope: only mart vendors (vType = 'mart', case-insensitive).
     */
    public function scopeMart($query)
    {
        return $query->whereRaw('LOWER(vType) = ?', ['mart']);
    }

    /**
     * Check if the given zone has at least one published mart vendor.
     * Uses: SELECT * FROM vendors WHERE vType = 'mart' AND zoneID = ? AND publish = 1
     *
     * @param string $zoneId Zone id (from zones table)
     * @return bool
     */
    public static function hasMartInZone(string $zoneId): bool
    {
        $zoneId = trim($zoneId);
        if ($zoneId === '') {
            return false;
        }

        return static::mart()
            ->where('zoneID', $zoneId)
            ->where('publish', 1)
            ->exists();
    }

    /**
     * Scope: only restaurant vendors (vType = 'restaurant', case-insensitive).
     */
    public function scopeRestaurant($query)
    {
        return $query->whereRaw('LOWER(vType) = ?', ['restaurant']);
    }

    /**
     * Check if the given zone has at least one published restaurant vendor.
     *
     * @param string $zoneId Zone id (from zones table)
     * @return bool
     */
    public static function hasRestaurantInZone(string $zoneId): bool
    {
        $zoneId = trim($zoneId);
        if ($zoneId === '') {
            return false;
        }

        return static::restaurant()
            ->where('zoneID', $zoneId)
            ->where('publish', 1)
            ->exists();
    }
}
