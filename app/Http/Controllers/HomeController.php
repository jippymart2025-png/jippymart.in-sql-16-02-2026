<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Models\Zone;
// SEO models removed for performance optimization

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
//        $route = \Route::currentRouteName();
//        if (!isset($_COOKIE['address_name']) && $route != 'set-location') {
//            \Redirect::to('set-location')->send();
//        }
    }

    /**
     * Show the application dashboard. Data is loaded via Home API (MySQL) in the view.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $seoData = [
            'title' => 'JippyMart - Your One-Stop Destination for Groceries & Daily Essentials',
            'description' => 'Get fresh groceries, medicines, and daily essentials delivered to your doorstep. Fast delivery, quality products, and great prices at JippyMart.'
        ];

        // Initial data from MySQL for home page (replaces Firebase)
        $globalSettings = Setting::getByDocument('globalSettings') ?: [];
        $restaurantNearBy = Setting::getByDocument('RestaurantNearBy') ?: [];
        $placeHolderImage = Setting::getByDocument('placeHolderImage') ?: [];
        $currency = Currency::where('isActive', 1)->first();
        $zones = Zone::where('publish', 1)->get()->map(function ($z) {
            return ['id' => $z->id, 'name' => $z->name, 'area' => $z->area];
        });

        // Banners from MySQL (menu_items): position top, published, ordered by set_order
        $banners = MenuItem::where('is_publish', 1)
            ->where('position', 'top')
            ->orderBy('set_order')
            ->get()
            ->map(function ($b) {
                return [
                    'id' => $b->id,
                    'photo' => $b->photo ?? '',
                    'redirect_type' => $b->redirect_type ?? '',
                    'redirect_id' => $b->redirect_id ?? '',
                    'restaurant_slug' => $b->restaurant_slug ?? '',
                    'zone_slug' => $b->zone_slug ?? '',
                    'set_order' => (int) ($b->set_order ?? 0),
                ];
            })
            ->values()
            ->all();

        $initialData = [
            'globalSettings' => $globalSettings,
            'RestaurantNearBy' => $restaurantNearBy,
            'placeHolderImage' => $placeHolderImage,
            'currency' => $currency ? [
                'symbol' => $currency->symbol ?? '₹',
                'symbolAtRight' => (bool) $currency->symbolAtRight,
                'decimal_degits' => (int) ($currency->decimal_degits ?? 0),
            ] : ['symbol' => '₹', 'symbolAtRight' => false, 'decimal_degits' => 0],
            'zones' => $zones,
            'banners' => $banners,
        ];

        return view('home', compact('seoData', 'initialData'));
    }

//    public function setLocation()
//    {
//        // Load required settings from MySQL instead of Firebase
//        $placeHolderImage = Setting::getByDocument('placeHolderImage') ?: [];
//        $globalSettings = Setting::getByDocument('globalSettings') ?: [];
//        $homepageTemplate = Setting::getByDocument('homepageTemplate') ?: [];
//
//        $layerData = [
//            'placeHolderImage' => $placeHolderImage,
//            'globalSettings' => $globalSettings,
//            'homepageTemplate' => $homepageTemplate['homepageTemplate'] ?? '',
//        ];
//
//        return view('layer', compact('layerData'));
//    }
}
