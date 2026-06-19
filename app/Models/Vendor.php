<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
        'workingHours' => 'array',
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
            ->inZone($zoneId)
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
     * Scope: match vendor type case-insensitively (e.g. "Restaurant" vs "restaurant").
     */
    public function scopeOfVendorType($query, string $vType)
    {
        return $query->whereRaw('LOWER(vType) = ?', [strtolower($vType)]);
    }

    /**
     * Scope: vendors in a delivery zone (zoneID and/or zone_slug from zone name).
     */
    public function scopeInZone($query, ?string $zoneId)
    {
        if ($zoneId === null || $zoneId === '') {
            return $query;
        }

        $zoneSlug = null;
        $zone = Zone::find($zoneId);
        if ($zone && !empty($zone->name)) {
            $zoneSlug = Str::slug($zone->name);
        }

        return $query->where(function ($q) use ($zoneId, $zoneSlug) {
            $q->where('zoneID', $zoneId);
            if ($zoneSlug) {
                $q->orWhere('zone_slug', $zoneSlug);
            }
        });
    }

    /**
     * Working hours as array (DB column is workingHours JSON string on production).
     */
    public function getWorkingHoursArray(): array
    {
        $raw = $this->workingHours ?? $this->attributes['working_hours'] ?? null;

        if (is_array($raw)) {
            return $raw;
        }

        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Vendor payload for home / all-restaurants front-end APIs.
     */
    public function toFrontendArray(): array
    {
        $arr = $this->toArray();
        $arr['id'] = $this->id;
        $arr['zoneId'] = $this->zoneID ?? null;
        $arr['workingHours'] = $this->getWorkingHoursArray();
        $arr['restaurant_slug'] = $this->restaurant_slug ?? 'restaurant';
        $arr['zone_slug'] = $this->zone_slug ?? 'zone';
        $arr['isOpen'] = (bool) ($this->isOpen ?? false);

        if (array_key_exists('enabledDiveInFuture', $this->getAttributes())) {
            $arr['enabledDiveInFuture'] = (bool) $this->enabledDiveInFuture;
        }

        return $arr;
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
            ->inZone($zoneId)
            ->where('publish', 1)
            ->exists();
    }
}
