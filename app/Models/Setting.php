<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $table = 'settings';
    
    public $timestamps = false;
    
    protected $fillable = [
        'document_name',
        'fields',
    ];

    protected $casts = [
        'fields' => 'array',
    ];

    /**
     * Get setting by document name
     */
    public static function getByDocument($documentName)
    {
        $cacheKey = 'jippymart_customer.settings.' . $documentName;

        return Cache::remember($cacheKey, 300, function () use ($documentName) {
            $rec = self::where('document_name', $documentName)->first();
            return $rec ? $rec->fields : [];
        });
    }

    /**
     * Update or create setting by document name
     */
    public static function updateByDocument($documentName, array $fields)
    {
        $updated = self::updateOrCreate(
            ['document_name' => $documentName],
            ['fields' => $fields]
        );

        // Invalidate cache for this document
        Cache::forget('jippymart_customer.settings.' . $documentName);

        return $updated;
    }

    /**
     * Get a specific field from a document
     */
    public static function getField($documentName, $fieldName, $default = null)
    {
        $fields = self::getByDocument($documentName);
        if (empty($fields) || !is_array($fields)) {
            return $default;
        }
        return $fields[$fieldName] ?? $default;
    }

    /**
     * Set a specific field in a document
     */
    public static function setField($documentName, $fieldName, $value)
    {
        $fields = self::getByDocument($documentName) ?: [];
        if (!is_array($fields)) {
            $fields = [];
        }
        $fields[$fieldName] = $value;

        return self::updateByDocument($documentName, $fields);
    }

    /**
     * Common document name scopes
     */
    public function scopeGlobalSettings($query)
    {
        return $query->where('document_name', 'globalSettings');
    }

    public function scopePlaceholderImage($query)
    {
        return $query->where('document_name', 'placeHolderImage');
    }

    public function scopeAdminCommission($query)
    {
        return $query->where('document_name', 'AdminCommission');
    }

    public function scopeRestaurant($query)
    {
        return $query->where('document_name', 'restaurant');
    }
}

