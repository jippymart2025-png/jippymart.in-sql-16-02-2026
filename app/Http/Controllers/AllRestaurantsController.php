<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use Session;

class AllRestaurantsController extends Controller
{
    public function __construct()
    {
//        if (!isset($_COOKIE['address_name'])) {
//            \Redirect::to('set-location')->send();
//        }
    }

    public function index()
    {
        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
        $nearBy = Setting::getByDocument('RestaurantNearBy') ?: [];
        $global = Setting::getByDocument('globalSettings') ?: [];

        $initialData = [
            'placeHolderImage' => $placeHolder,
            'placeHolderImageSrc' => $placeHolder['image'] ?? asset('img/placeholder.png'),
            'RestaurantNearBy' => $nearBy,
            'globalSettings' => $global,
            'apiVendorsUrl' => route('all-restaurants.vendors'),
            'homeApiBase' => url('home-api'),
        ];

        return view('allrestaurants.index', ['initialData' => $initialData]);
    }

    public function dineinRestaurants()
    {
        return view('dinein.index');
    }

    public function RestaurantsbyCategory($title)
    {
        // Primary lookup by category title (new behavior)
        // Keep numeric fallback for old links so existing URLs continue to work.
        if (is_numeric($title)) {
            $category = VendorCategory::find($title);
        } else {
            $decodedTitle = urldecode($title);
            $category = VendorCategory::where('title', $decodedTitle)->first();
        }
        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
        $placeholderImageSrc = $placeHolder['image'] ?? asset('img/placeholder.png');

        return view('allrestaurants.bycategory', [
            'id' => $category->id ?? null,
            'category' => $category,
            'placeholderImageSrc' => $placeholderImageSrc,
        ]);
    }

    /**
     * Return vendors in zone (MySQL). Optional: lat, lng, radius_km, dinein.
     */
    public function getVendors(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $categoryId = $request->input('category_id');
        $lat = $request->has('lat') ? (float) $request->input('lat') : null;
        $lng = $request->has('lng') ? (float) $request->input('lng') : null;
        $radiusKm = $request->has('radius_km') ? (float) $request->input('radius_km') : null;
        $dinein = $request->boolean('dinein');

        if (!$zoneId) {
            return response()->json([]);
        }

        $query = Vendor::where('publish', 1)->where('zoneID', $zoneId)->where('vType', 'restaurant');

        // Optional: filter by food category using JSON category_id/categoryID column
        if ($categoryId) {
            $table = (new Vendor)->getTable();
            if (Schema::hasColumn($table, 'category_id')) {
                $query->whereRaw('JSON_CONTAINS(category_id, ?)', ['"' . $categoryId . '"']);
            } elseif (Schema::hasColumn($table, 'categoryID')) {
                $query->whereRaw('JSON_CONTAINS(categoryID, ?)', ['"' . $categoryId . '"']);
            }
        }

        if ($dinein && Schema::hasColumn((new Vendor)->getTable(), 'enabledDiveInFuture')) {
            $query->where('enabledDiveInFuture', true);
        }

        $limit = (int) $request->input('limit', 150);
        $offset = (int) $request->input('offset', 0);

        $total = $query->count();
        $vendors = $query->offset($offset)->limit($limit)->get();

        $list = [];

        foreach ($vendors as $v) {
            $row = $this->formatVendor($v);
            if ($lat !== null && $lng !== null && $v->latitude !== null && $v->longitude !== null) {
                $row['distance_km'] = $this->haversineKm($lat, $lng, (float) $v->latitude, (float) $v->longitude);
                if ($radiusKm !== null && $radiusKm > 0 && $row['distance_km'] > $radiusKm) {
                    continue;
                }
            }
            $list[] = $row;
        }

        if ($lat !== null && $lng !== null && isset($list[0]['distance_km'])) {
            usort($list, function ($a, $b) {
                return ($a['distance_km'] ?? 0) <=> ($b['distance_km'] ?? 0);
            });
        }

        // Backward compatible: plain list unless with_meta=true
        if (!$request->boolean('with_meta')) {
            return response()->json($list);
        }

        $currentPage = (int) floor($offset / max(1, $limit)) + 1;
        $lastPage = $limit > 0 ? (int) ceil($total / $limit) : 1;

        return response()->json([
            'data' => $list,
            'meta' => [
                'current_page' => $currentPage,
                'per_page' => $limit,
                'total' => $total,
                'last_page' => $lastPage,
                'has_more' => ($offset + $limit) < $total,
            ],
        ]);
    }

    private function formatVendor(Vendor $v): array
    {
        $arr = $v->toArray();
        $arr['id'] = $v->id;
        $arr['zoneId'] = $v->zoneID ?? null;
        $arr['workingHours'] = $v->working_hours ?? [];
        $arr['restaurant_slug'] = $v->restaurant_slug ?? 'restaurant';
        $arr['zone_slug'] = $v->zone_slug ?? 'zone';
        $arr['isOpen'] = (bool) ($v->isOpen ?? $v->is_open ?? false);
        // Avoid per-row schema lookups; if the attribute doesn't exist it will simply be null
        if (array_key_exists('enabledDiveInFuture', $v->getAttributes())) {
            $arr['enabledDiveInFuture'] = (bool) $v->enabledDiveInFuture;
        }
        return $arr;
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($R * $c, 2);
    }
}
