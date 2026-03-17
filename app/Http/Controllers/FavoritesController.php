<?php

namespace App\Http\Controllers;

use App\Models\FavoriteItem;
use App\Models\FavoriteRestaurant;
use App\Models\Vendor;
use App\Models\VendorProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FavoritesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('favourites.favouritesVendor');
    }

    public function favProduct()
    {
        return view('favourites.favouritesProduct');
    }

    /**
     * Favorite stores list (MySQL-backed, replaces Firebase favorite_restaurant).
     */
    public function listVendors(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['data' => [], 'next_page' => null]);
        }

        $perPage = (int) $request->input('per_page', 10);
        $page = max(1, (int) $request->input('page', 1));
        $skip = ($page - 1) * $perPage;

        $favoritesQuery = FavoriteRestaurant::where('user_id', $user->id);
        $total = $favoritesQuery->count();
        if ($total === 0) {
            return response()->json(['data' => [], 'next_page' => null]);
        }

        $favorites = $favoritesQuery
            ->orderByDesc('id')
            ->skip($skip)
            ->take($perPage)
            ->get();

        $vendorIds = $favorites->pluck('restaurant_id')->filter()->unique()->values()->all();
        $vendors = Vendor::whereIn('id', $vendorIds)->where('publish', 1)->get()->keyBy('id');

        $list = [];
        foreach ($favorites as $fav) {
            $v = $vendors->get($fav->restaurant_id);
            if (!$v) {
                continue;
            }
            $rating = 0;
            $reviews = 0;
            if (!empty($v->reviewsCount) && !empty($v->reviewsSum)) {
                $reviews = (int) $v->reviewsCount;
                $rating = $reviews > 0 ? round($v->reviewsSum / $reviews, 1) : 0;
            }
            $list[] = [
                'id' => (string) $v->id,
                'title' => $v->title ?? '',
                'photo' => $v->photo ?? '',
                'location' => $v->location ?? '',
                'restaurant_slug' => $v->restaurant_slug ?? 'restaurant',
                'zone_slug' => $v->zone_slug ?? 'zone',
                'rating' => $rating,
                'reviews' => $reviews,
            ];
        }

        $nextPage = ($skip + $perPage) < $total ? $page + 1 : null;
        return response()->json([
            'data' => $list,
            'next_page' => $nextPage,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => (int) ceil($total / $perPage),
            ],
        ]);
    }

    public function removeVendor(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $vendorId = $request->input('vendor_id');
        if (!$vendorId) {
            return response()->json(['success' => false], 422);
        }

        FavoriteRestaurant::where('user_id', $user->id)
            ->where('restaurant_id', $vendorId)
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Toggle a restaurant as favorite for the current user (add/remove).
     */
    public function toggleVendor(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => trans('lang.login_to_favorite'),
            ], 401);
        }

        $vendorId = $request->input('vendor_id');
        if (!$vendorId) {
            return response()->json(['success' => false], 422);
        }

        $existing = FavoriteRestaurant::where('user_id', $user->id)
            ->where('restaurant_id', $vendorId)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFavorite = false;
        } else {
            FavoriteRestaurant::create([
                'user_id' => (string) $user->id,
                'restaurant_id' => (string) $vendorId,
            ]);
            $isFavorite = true;
        }

        return response()->json([
            'success' => true,
            'is_favorite' => $isFavorite,
        ]);
    }

    /**
     * Favorite products list (MySQL-backed, replaces Firebase favorite_item).
     */
    public function listProducts(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['data' => [], 'next_page' => null]);
        }

        $perPage = (int) $request->input('per_page', 10);
        $page = max(1, (int) $request->input('page', 1));
        $skip = ($page - 1) * $perPage;

        $favoritesQuery = FavoriteItem::where('user_id', $user->id);
        $total = $favoritesQuery->count();
        if ($total === 0) {
            return response()->json(['data' => [], 'next_page' => null]);
        }

        $favorites = $favoritesQuery
            ->orderByDesc('id')
            ->skip($skip)
            ->take($perPage)
            ->get();

        $productIds = $favorites->pluck('product_id')->filter()->unique()->values()->all();
        $products = VendorProduct::whereIn('id', $productIds)
            ->where('publish', 1)
            ->get()
            ->keyBy('id');

        $list = [];
        foreach ($favorites as $fav) {
            $p = $products->get($fav->product_id);
            if (!$p) {
                continue;
            }
            $price = (float) ($p->price ?? 0);
            $disPrice = (float) ($p->disPrice ?? 0);
            $rating = 0;
            $reviews = 0;
            if (!empty($p->reviewsCount) && !empty($p->reviewsSum)) {
                $reviews = (int) $p->reviewsCount;
                $rating = $reviews > 0 ? round($p->reviewsSum / $reviews, 1) : 0;
            }
            $list[] = [
                'id' => (string) $p->id,
                'name' => $p->name ?? '',
                'photo' => $p->photo ?? '',
                'price' => $price,
                'disPrice' => $disPrice,
                'rating' => $rating,
                'reviews' => $reviews,
            ];
        }

        $nextPage = ($skip + $perPage) < $total ? $page + 1 : null;
        return response()->json([
            'data' => $list,
            'next_page' => $nextPage,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => (int) ceil($total / $perPage),
            ],
        ]);
    }

    public function removeProduct(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $productId = $request->input('product_id');
        if (!$productId) {
            return response()->json(['success' => false], 422);
        }

        FavoriteItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Toggle a product as favorite for the current user (add/remove).
     */
    public function toggleProduct(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => trans('lang.login_to_favorite'),
            ], 401);
        }

        $productId = $request->input('product_id');
        if (!$productId) {
            return response()->json(['success' => false], 422);
        }

        $existing = FavoriteItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFavorite = false;
        } else {
            FavoriteItem::create([
                'user_id' => (string) $user->id,
                'product_id' => (string) $productId,
            ]);
            $isFavorite = true;
        }

        return response()->json([
            'success' => true,
            'is_favorite' => $isFavorite,
        ]);
    }
}

