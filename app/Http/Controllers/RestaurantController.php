<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Storage;
use Google\Client as Google_Client;
use App\Helpers\UrlHelper;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorProduct;
use App\Models\VendorCategory;
use App\Models\Coupon;
// SEO models removed for performance optimization

class RestaurantController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Removed global cookie check to allow public access to restaurant pages
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $vendors = Vendor::where('publish', 1)->orderBy('title')->get();

        $seoData = [
            'title' => 'Restaurants - JippyMart',
            'description' => 'Find the best restaurants and food delivery options near you. Order from top-rated restaurants with fast delivery.'
        ];

        return view('restaurant.restaurant', [
            'cart' => $cart,
            'vendors' => $vendors,
            'vendor' => null,
            'categories' => collect(),
            'products' => collect(),
            'pageKey' => 'restaurants',
            'seoData' => $seoData,
        ]);
    }

//    public function show($id, $zoneSlug, $restaurantSlug)
//    {
//        // Fetch restaurant (vendor) from MySQL
//        $vendor = Vendor::where('id', $id)->firstOrFail();
//
//        // Ensure slugs are in sync; if not, redirect to canonical URL
//        if ($vendor->restaurant_slug && $vendor->zone_slug) {
//            if ($restaurantSlug !== $vendor->restaurant_slug || $zoneSlug !== $vendor->zone_slug) {
//                // Route parameters must match route definition: {id}/{zone_slug}/{restaurant_slug}
//                return redirect()->route('restaurant.show', [
//                    'id' => $vendor->id,
//                    'zone_slug' => $vendor->zone_slug,
//                    'restaurant_slug' => $vendor->restaurant_slug,
//                ]);
//            }
//        }
//
//        // Load products first so we know which category IDs are used
//        $products = VendorProduct::where('vendorID', $vendor->id)
//            ->where('publish', 1)
//            ->orderBy('createdAt')
//            ->get();
//
//        // Category IDs from vendor_products (categoryID column)
//        $productCategoryIds = $products->pluck('categoryID')->unique()->filter()->values()->all();
//
//        // Load categories from vendor_categories: either for this restaurant or by IDs used in products
//        $categories = VendorCategory::when(!empty($productCategoryIds), function ($q) use ($productCategoryIds) {
//            $q->whereIn('id', $productCategoryIds);
//        }, function ($q) use ($vendor) {
//            $q->where('restaurant_id', $vendor->id);
//        })
//            ->where('publish', 1)
//            ->orderBy('title')
//            ->get();
//
//        // Active coupons for this restaurant (MySQL)
//        $coupons = Coupon::where('isEnabled', 1)
//            ->where(function ($q) {
//                $q->whereNull('expiresAt')->orWhere('expiresAt', '>=', now());
//            })
//            ->orderBy('expiresAt')
//            ->get();
//
//        // SEO data removed for performance optimization
//        $seoData = [
//            'title' => $vendor->title . ' - Restaurant - JippyMart',
//            'description' => 'Order food from ' . $vendor->title . ' restaurant. Fast delivery, fresh food, and great prices at JippyMart.'
//        ];
//
//        $dynamicTitle = $seoData['title'];
//        $dynamicDescription = $seoData['description'];
//        $dynamicImage = $vendor->photo ?: '/images/restaurants/' . $restaurantSlug . '.jpg';
//
//        // Placeholder image for products (fallback when no product image)
//        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
//        $placeHolderImageSrc = isset($placeHolder['image']) && $placeHolder['image']
//            ? $placeHolder['image']
//            : asset('img/placeholder.png');
//
//        return view('restaurant.restaurant', [
//            'vendor' => $vendor,
//            'categories' => $categories,
//            'products' => $products,
//            'restaurantId' => $vendor->id,
//            'restaurantSlug' => $restaurantSlug,
//            'zoneSlug' => $zoneSlug,
//            'pageKey' => 'restaurant',
//            'seoData' => $seoData,
//            'dynamicTitle' => $dynamicTitle,
//            'dynamicDescription' => $dynamicDescription,
//            'dynamicImage' => $dynamicImage,
//            'coupons' => $coupons,
//            'placeHolderImageSrc' => $placeHolderImageSrc,
//        ]);
//    }

    public function show($zoneSlug, $restaurantSlug)
    {
        // Look up vendor by both slugs (no ID in URL)
        $vendor = Vendor::where('restaurant_slug', $restaurantSlug)
            ->where('zone_slug', $zoneSlug)
            ->firstOrFail();

        // Load products
        $products = VendorProduct::where('vendorID', $vendor->id)
            ->where('publish', 1)
            ->orderBy('createdAt')
            ->get();

        $productCategoryIds = $products->pluck('categoryID')->unique()->filter()->values()->all();

        $categories = VendorCategory::when(!empty($productCategoryIds), function ($q) use ($productCategoryIds) {
            $q->whereIn('id', $productCategoryIds);
        }, function ($q) use ($vendor) {
            $q->where('restaurant_id', $vendor->id);
        })
            ->where('publish', 1)
            ->orderBy('title')
            ->get();

        $coupons = Coupon::where('isEnabled', 1)
            ->where(function ($q) {
                $q->whereNull('expiresAt')->orWhere('expiresAt', '>=', now());
            })
            ->orderBy('expiresAt')
            ->get();

        $seoData = [
            'title' => $vendor->title . ' - Restaurant - JippyMart',
            'description' => 'Order food from ' . $vendor->title . ' restaurant. Fast delivery, fresh food, and great prices at JippyMart.'
        ];

        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
        $placeHolderImageSrc = isset($placeHolder['image']) && $placeHolder['image']
            ? $placeHolder['image']
            : asset('img/placeholder.png');

        return view('restaurant.restaurant', [
            'vendor'               => $vendor,
            'categories'           => $categories,
            'products'             => $products,
            'restaurantId'         => $vendor->id,   // still available in the VIEW, just not in the URL
            'restaurantSlug'       => $restaurantSlug,
            'zoneSlug'             => $zoneSlug,
            'pageKey'              => 'restaurant',
            'seoData'              => $seoData,
            'dynamicTitle'         => $seoData['title'],
            'dynamicDescription'   => $seoData['description'],
            'dynamicImage'         => $vendor->photo ?: '/images/restaurants/' . $restaurantSlug . '.jpg',
            'coupons'              => $coupons,
            'placeHolderImageSrc'  => $placeHolderImageSrc,
        ]);
    }
    
    public function categoryList()
    {
        $categories = VendorCategory::where('publish', 1)
            ->whereExists(function ($query) {
                $query->select(\DB::raw(1))
                    ->from('vendor_products')
                    ->whereColumn('vendor_products.categoryID', 'vendor_categories.id')
                    ->where('vendor_products.publish', 1);
            })
            ->orderBy('title')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'title' => $c->title ?? '',
                    'photo' => $c->photo ?? '',
                ];
            });

        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
        $placeHolderImageSrc = isset($placeHolder['image']) ? $placeHolder['image'] : asset('img/placeholder.png');

        $seoData = [
            'title' => 'Food Categories - JippyMart',
            'description' => 'Browse food categories and find your favorite dishes. Order from various cuisines with fast delivery.'
        ];

        return view('restaurant.categorylist', [
            'pageKey' => 'categories',
            'seoData' => $seoData,
            'categories' => $categories,
            'placeHolderImageSrc' => $placeHolderImageSrc,
        ]);
    }

    public function categoryDetail($id)
    {
        return view('restaurant.list',['id'=>$id]);
    }

    public function sendnotification(Request $request)
    {
        if(Storage::disk('local')->has('firebase/credentials.json')){

            $client= new Google_Client();
            $client->setAuthConfig(storage_path('app/firebase/credentials.json'));
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
            $client->refreshTokenWithAssertion();
            $client_token = $client->getAccessToken();
            $access_token = $client_token['access_token'];

            $fcm_token = $request->fcm;

            if(!empty($access_token) && !empty($fcm_token)){

                $projectId = env('FIREBASE_PROJECT_ID');
                $url = 'https://fcm.googleapis.com/v1/projects/'.$projectId.'/messages:send';

                $data = [
                    'message' => [
                        'notification' => [
                            'title' => $request->subject,
                            'body' => $request->message,
                        ],
                        'token' => $fcm_token,
                    ],
                ];

                $headers = array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$access_token
                );

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

                $result = curl_exec($ch);
                if ($result === FALSE) {
                    die('FCM Send Error: ' . curl_error($ch));
                }
                curl_close($ch);
                $result=json_decode($result);

                $response = array();
                $response['success'] = true;
                $response['message'] = 'Notification successfully sent.';
                $response['result'] = $result;

            }else{
                $response = array();
                $response['success'] = false;
                $response['message'] = 'Missing sender id or token to send notification.';
            }

        }else{
            $response = array();
            $response['success'] = false;
            $response['message'] = 'Firebase credentials file not found.';
        }

        return response()->json($response);
    }
}

