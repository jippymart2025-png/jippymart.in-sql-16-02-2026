<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Currency;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorCategory;
use App\Models\VendorProduct;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

class HomeApiController extends Controller
{
    /**
     * Combined settings for home page (globalSettings, RestaurantNearBy, placeHolderImage, DeliveryCharge, restaurant, footerTemplate, languages).
     */
    public function getSettings(): JsonResponse
    {
        $global = Setting::getByDocument('globalSettings') ?: [];
        $nearBy = Setting::getByDocument('RestaurantNearBy') ?: [];
        $placeholder = Setting::getByDocument('placeHolderImage') ?: [];
        $deliveryCharge = Setting::getByDocument('DeliveryCharge') ?: [];
        $restaurant = Setting::getByDocument('restaurant') ?: [];
        $footer = Setting::getByDocument('footerTemplate') ?: [];
        $languages = Setting::getByDocument('languages') ?: [];

        return response()->json([
            'globalSettings' => $global,
            'RestaurantNearBy' => $nearBy,
            'placeHolderImage' => $placeholder,
            'DeliveryCharge' => $deliveryCharge,
            'restaurant' => $restaurant,
            'footerTemplate' => $footer,
            'languages' => $languages,
        ]);
    }

    /**
     * Active currency (first active).
     */
    public function getCurrency(): JsonResponse
    {
        $c = Cache::remember('jippymart_customer.currency.active', 600, function () {
            return Currency::where('isActive', 1)->first();
        });
        if (!$c) {
            return response()->json([
                'symbol' => '₹',
                'symbolAtRight' => false,
                'decimal_degits' => 0,
            ]);
        }
        return response()->json([
            'symbol' => $c->symbol ?? '₹',
            'symbolAtRight' => (bool) $c->symbolAtRight,
            'decimal_degits' => (int) ($c->decimal_degits ?? 0),
        ]);
    }

    /**
     * Zones with area (polygon) for client-side point-in-polygon. Only published.
     */
    public function getZones(): JsonResponse
    {
        $zones = Cache::remember('jippymart_customer.zones.published', 600, function () {
            return Zone::where('publish', 1)->get()->map(function ($z) {
                return [
                    'id' => $z->id,
                    'name' => $z->name,
                    'area' => $z->area,
                ];
            });
        });
        return response()->json($zones);
    }

    /**
     * Resolve zone id for lat/lng (server-side point-in-polygon).
     */
    public function checkZone(Request $request): JsonResponse
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        if ($lat === null || $lng === null) {
            return response()->json(['zone_id' => null, 'zone' => null], 400);
        }
        $result = Zone::getCurrentZone($lat, $lng);
        $zone = $result['zone'];
        return response()->json([
            'zone_id' => $zone ? $zone->id : null,
            'zone' => $zone ? ['id' => $zone->id, 'name' => $zone->name] : null,
        ]);
    }

    /**
     * Check if the given zone has at least one published restaurant (for home page).
     * GET home-api/check-restaurant-zone?zone_id=...
     */
    public function checkRestaurantZone(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        if ($zoneId === null || $zoneId === '') {
            return response()->json(['restaurant_available' => false]);
        }
        return response()->json([
            'restaurant_available' => Vendor::hasRestaurantInZone((string) $zoneId),
        ]);
    }

    /**
     * Banners (menu_items) for a zone, position top, published, ordered by set_order.
     */
    public function getBanners(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $cacheKey = 'jippymart_customer.banners.top.' . ($zoneId ?: 'all');

        $banners = Cache::remember($cacheKey, 300, function () use ($zoneId) {
            $query = MenuItem::where('is_publish', 1)->where('position', 'top');
            if ($zoneId) {
                $query->where('zoneId', $zoneId);
            }
            return $query->orderBy('set_order')->get()->map(function ($b) {
                return [
                    'id' => $b->id,
                    'photo' => $b->photo,
                    'redirect_type' => $b->redirect_type ?? '',
                    'redirect_id' => $b->redirect_id ?? '',
                    'restaurant_slug' => $b->restaurant_slug ?? '',
                    'zone_slug' => $b->zone_slug ?? '',
                    'set_order' => (int) ($b->set_order ?? 0),
                ];
            });
        });
        return response()->json($banners);
    }

    /**
     * Top categories (vendor_categories), published, limit 6.
     */
    public function getCategories(): JsonResponse
    {
        $cats = Cache::remember('jippymart_customer.categories.top6', 600, function () {
            return VendorCategory::where('publish', 1)->limit(6)->get()->map(function ($c) {
                return [
                    'id' => $c->id,
                    'title' => $c->title,
                    'photo' => $c->photo ?? '',
                ];
            });
        });
        return response()->json($cats);
    }

    /**
     * Vendors (restaurants) in zone with optional sort/filters. Paginated.
     */
    public function getVendors(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $limit = (int) $request->input('limit', 12);
        $offset = (int) $request->input('offset', 0);
        $sort = $request->input('sort', 'popular');
        $status = $request->input('status', 'all');
        $vType = $request->input('v_type', 'restaurant');

        $query = Vendor::where('publish', 1)->where('vType', $vType);
        if ($zoneId) {
            $query->where('zoneID', $zoneId);
        }

        if ($sort === 'rating') {
            $query->orderByRaw('(reviewsSum / NULLIF(reviewsCount, 0)) DESC');
        } elseif ($sort === 'newest') {
            $query->orderBy('createdAt', 'desc');
        } else {
            $query->orderBy('title');
        }

        $total = $query->count();
        $vendors = $query->offset($offset)->limit($limit)->get();
        $list = $this->formatVendorsForFront($vendors);

        // Keep backward compatibility: default response is the original plain list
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

    /**
     * Popular vendors in zone (limit 4).
     */
    public function getPopularVendors(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $limit = (int) $request->input('limit', 4);
        $query = Vendor::where('publish', 1)->where('vType', 'restaurant');
        if ($zoneId) {
            $query->where('zoneID', $zoneId);
        }
        $query->orderByRaw('(reviewsSum / NULLIF(reviewsCount, 0)) DESC')->limit($limit);
        $vendors = $query->get();
        return response()->json($this->formatVendorsForFront($vendors));
    }

    /**
     * Vendors that have a category (categoryID contains or category relation). Limit 4.
     */
    public function getVendorsByCategory(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $categoryId = $request->input('category_id');
        $limit = (int) $request->input('limit', 4);
        if (!$categoryId) {
            return response()->json([]);
        }
        $query = Vendor::where('publish', 1);
        if ($zoneId) {
            $query->where('zoneID', $zoneId);
        }
        $table = (new Vendor)->getTable();
        if (Schema::hasColumn($table, 'category_id')) {
            $query->whereRaw('JSON_CONTAINS(category_id, ?)', ['"' . $categoryId . '"']);
        } elseif (Schema::hasColumn($table, 'categoryID')) {
            $query->whereRaw('JSON_CONTAINS(categoryID, ?)', ['"' . $categoryId . '"']);
        }
        $vendors = $query->limit($limit)->get();
        return response()->json($this->formatVendorsForFront($vendors));
    }

    /**
     * Check if any vendor in zone has this category (for catHaveStores).
     */
    public function categoryHasStores(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $categoryId = $request->input('category_id');
        if (!$categoryId) {
            return response()->json(['has_stores' => false]);
        }
        $table = (new Vendor)->getTable();
        $query = Vendor::where('publish', 1)->where('zoneID', $zoneId);
        if (Schema::hasColumn($table, 'category_id')) {
            $query->whereRaw('JSON_CONTAINS(category_id, ?)', ['"' . $categoryId . '"']);
        } elseif (Schema::hasColumn($table, 'categoryID')) {
            $query->whereRaw('JSON_CONTAINS(categoryID, ?)', ['"' . $categoryId . '"']);
        }
        return response()->json(['has_stores' => $query->exists()]);
    }

    /**
     * Min price per vendor (from vendor_products, publish=1).
     */
    public function getVendorMinPrices(Request $request): JsonResponse
    {
        $ids = $request->input('vendor_ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json([]);
        }
        // Limit to first 50 vendor IDs to keep query bounded (same behaviour as before)
        $vendorIds = array_values(array_unique(array_slice($ids, 0, 50)));

        // Single batched query instead of one query per vendor (avoids N+1)
        $products = VendorProduct::where('publish', 1)
            ->whereIn('vendorID', $vendorIds)
            ->get();

        $groupedByVendor = $products->groupBy('vendorID');
        $prices = [];

        foreach ($vendorIds as $vendorId) {
            $vendorProducts = $groupedByVendor->get($vendorId, collect());

            $min = $vendorProducts->min(function ($p) {
                $price = (float) $p->price;
                if ($p->disPrice && (float) $p->disPrice > 0) {
                    $price = (float) $p->disPrice;
                }
                $attrs = $p->item_attribute;
                if (is_array($attrs) && !empty($attrs['variants'])) {
                    foreach ($attrs['variants'] as $v) {
                        $vp = (float) ($v['variant_price'] ?? 0);
                        if ($vp > 0 && $vp < $price) {
                            $price = $vp;
                        }
                    }
                }
                return $price;
            });

            $prices[$vendorId] = $min !== null && $min > 0 ? round($min, 2) : 0;
        }

        return response()->json($prices);
    }

    /**
     * Single vendor details (for banner redirect slug and delivery options).
     */
    public function getVendorDetails(string $id): JsonResponse
    {
        $v = Vendor::find($id);
        if (!$v) {
            return response()->json(['restaurant_slug' => 'restaurant', 'zone_slug' => 'zone']);
        }
        // Return full vendor for search/listing (includes delivery fields)
        $list = $this->formatVendorsForFront(collect([$v]));
        $arr = $list[0] ?? [];
        $arr['isSelfDelivery'] = (bool) ($v->isSelfDelivery ?? false);
        $arr['deliveryCharge'] = (float) ($v->deliveryCharge ?? 0);
        $arr['subscription_plan'] = $v->subscription_plan ?? null;
        return response()->json($arr);
    }

    /**
     * Coupons for a vendor (for getMinDiscount). Returns list with discount.
     */
    public function getCouponsByVendor(Request $request): JsonResponse
    {
        $vendorId = $request->input('vendor_id');
        $coupons = Coupon::where('resturant_id', $vendorId)
            ->where('isEnabled', 1)
            ->where('expiresAt', '>=', now())
            ->get()
            ->map(function ($c) {
                return ['id' => $c->id, 'discount' => (int) $c->discount, 'code' => $c->code];
            });
        return response()->json($coupons);
    }

    /**
     * Expired/invalid vendor ids for subscription model (checkVendors).
     */
    public function getExpiredVendors(): JsonResponse
    {
        $subscriptionSetting = Setting::getByDocument('restaurant');
        $subscriptionModel = $subscriptionSetting['subscription_model'] ?? false;
        $expired = [];
        if ($subscriptionModel && (Schema::hasColumn((new Vendor)->getTable(), 'subscription_expiry_date') || Schema::hasColumn((new Vendor)->getTable(), 'subscriptionExpiryDate'))) {
            $col = Schema::hasColumn((new Vendor)->getTable(), 'subscription_expiry_date') ? 'subscription_expiry_date' : 'subscriptionExpiryDate';
            $vendors = Vendor::whereNotNull($col)->get();
            foreach ($vendors as $v) {
                $expiry = $v->subscription_expiry_date ?? $v->subscriptionExpiryDate ?? null;
                if (!$expiry) continue;
                $ts = is_numeric($expiry) ? $expiry : (is_string($expiry) ? strtotime($expiry) : null);
                if ($ts && $ts < time()) {
                    $expired[] = $v->id;
                }
            }
        }
        return response()->json($expired);
    }

    /**
     * List of vendor ids in zone (for banner "available_stores").
     */
    public function getVendorIdsInZone(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        if (!$zoneId) {
            return response()->json([]);
        }
        $ids = Vendor::where('publish', 1)->where('zoneID', $zoneId)->pluck('id')->toArray();
        return response()->json($ids);
    }

    /**
     * Products (vendor_products) for vendors in zone (for search page).
     */
    public function getProductsInZone(Request $request): JsonResponse
    {
        $zoneId = $request->input('zone_id');
        $limit = (int) $request->input('limit', 500);
        if (!$zoneId) {
            return response()->json([]);
        }
        $vendorIds = Vendor::where('publish', 1)->where('zoneID', $zoneId)->pluck('id')->toArray();
        if (empty($vendorIds)) {
            return response()->json([]);
        }
        $products = VendorProduct::where('publish', 1)
            ->whereIn('vendorID', $vendorIds)
            ->limit($limit)
            ->get();
        $list = $products->map(function ($p) {
            $arr = $p->toArray();
            $arr['id'] = $p->id;
            $arr['vendorID'] = $p->vendorID;
            $arr['name'] = $p->name ?? '';
            $arr['price'] = (float) ($p->price ?? 0);
            $arr['disPrice'] = (float) ($p->disPrice ?? 0);
            $arr['photo'] = $p->photo ?? '';
            $arr['takeawayOption'] = (bool) ($p->takeawayOption ?? false);
            $arr['item_attribute'] = $p->item_attribute;
            $arr['reviewsSum'] = $p->reviewsSum ?? 0;
            $arr['reviewsCount'] = $p->reviewsCount ?? 0;
            return $arr;
        })->toArray();
        return response()->json($list);
    }

    private function formatVendorsForFront($vendors)
    {
        return $vendors->map(function ($v) {
            $arr = $v->toArray();
            $arr['id'] = $v->id;
            $arr['zoneId'] = $v->zoneID ?? $v->zone_id ?? null;
            $arr['workingHours'] = $v->working_hours ?? $v->workingHours ?? [];
            $arr['restaurant_slug'] = $v->restaurant_slug ?? 'restaurant';
            $arr['zone_slug'] = $v->zone_slug ?? 'zone';
            $arr['isOpen'] = (bool) ($v->isOpen ?? $v->is_open ?? false);
            return $arr;
        })->toArray();
    }
}
