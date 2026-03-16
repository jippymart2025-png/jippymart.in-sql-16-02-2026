<?php

namespace App\Http\Controllers;

use App\Services\RateLimitService;
use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected $searchService;
    protected $rateLimitService;

    public function __construct(SearchService $searchService, RateLimitService $rateLimitService)
    {
        $this->searchService = $searchService;
        $this->rateLimitService = $rateLimitService;

        if (!request()->is('api/*') && !isset($_COOKIE['address_name'])) {
            \Redirect::to('set-location')->send();
        }
    }

    /**
     * Show the search page.
     */
    public function index()
    {
        $initialData = [
            'placeHolderImage' => \App\Models\Setting::getByDocument('placeHolderImage') ?: [],
            'currency' => null,
            'globalSettings' => \App\Models\Setting::getByDocument('globalSettings') ?: [],
            'zones' => \App\Models\Zone::where('publish', 1)->get()->map(function ($z) {
                return ['id' => $z->id, 'name' => $z->name, 'area' => $z->area];
            })->toArray(),
        ];
        $currency = \App\Models\Currency::where('isActive', 1)->first();
        if ($currency) {
            $initialData['currency'] = [
                'symbol' => $currency->symbol ?? '₹',
                'symbolAtRight' => (bool) $currency->symbolAtRight,
                'decimal_degits' => (int) ($currency->decimal_degits ?? 0),
            ];
        }
        return view('search.search', ['searchInitialData' => $initialData]);
    }

    /**
     * Search categories API (MySQL: mart_categories).
     */
    public function searchCategories(Request $request): JsonResponse
    {
        $startTime = microtime(true);
        $clientIp = $request->ip();
        $userAgent = $request->userAgent();
        $rateLimitKey = 'search_' . md5($clientIp . $userAgent);

        try {
            if (!$this->rateLimitService->isAllowed($rateLimitKey, 60, 60)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rate limit exceeded. Please try again later.',
                    'rate_limit' => $this->rateLimitService->getInfo($rateLimitKey, 60),
                    'retry_after' => 60
                ], 429);
            }

            $request->validate([
                'q' => 'nullable|string|max:100',
                'page' => 'nullable|integer|min:1|max:100',
                'limit' => 'nullable|integer|min:1|max:50'
            ]);

            $searchTerm = $request->input('q', '');
            $page = (int) $request->input('page', 1);
            $limit = (int) $request->input('limit', 20);
            $offset = ($page - 1) * $limit;

            $result = $this->searchService->searchCategories($searchTerm, $limit, $offset);

            $responseTime = round((microtime(true) - $startTime) * 1000, 2);

            return response()->json([
                'success' => true,
                'message' => 'Categories retrieved successfully',
                'data' => $result['data'],
                'pagination' => [
                    'current_page' => $result['current_page'],
                    'per_page' => $result['per_page'],
                    'total' => $result['total'],
                    'has_more' => $result['has_more']
                ],
                'search_term' => $searchTerm,
                'response_time_ms' => $responseTime,
                'rate_limit' => $this->rateLimitService->getInfo($rateLimitKey, 60)
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
                'response_time_ms' => round((microtime(true) - $startTime) * 1000, 2)
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Category search error: ' . $e->getMessage());
            $fallback = $this->getFallbackResponse($searchTerm ?? '', $limit ?? 20, $offset ?? 0);
            return response()->json([
                'success' => true,
                'message' => 'Categories retrieved from fallback data due to service error',
                'data' => $fallback['data'],
                'pagination' => $fallback['pagination'],
                'search_term' => $searchTerm ?? '',
                'fallback' => true,
                'response_time_ms' => round((microtime(true) - $startTime) * 1000, 2)
            ], 200);
        }
    }

    private function getFallbackResponse(string $searchTerm, int $limit, int $offset): array
    {
        $fallbackData = [
            ['id' => 'fallback_1', 'title' => 'Groceries', 'description' => 'Fresh groceries and daily essentials', 'photo' => '/img/pro1.jpg', 'section' => 'Grocery & Kitchen', 'category_order' => 1, 'section_order' => 1, 'show_in_homepage' => true],
            ['id' => 'fallback_2', 'title' => 'Medicine', 'description' => 'Health and wellness products', 'photo' => '/img/pro2.jpg', 'section' => 'Pharmacy & Health', 'category_order' => 2, 'section_order' => 2, 'show_in_homepage' => true],
            ['id' => 'fallback_3', 'title' => 'Pet Care', 'description' => 'Pet supplies and care products', 'photo' => '/img/pro3.jpg', 'section' => 'Pet Care', 'category_order' => 3, 'section_order' => 3, 'show_in_homepage' => true]
        ];
        if (!empty($searchTerm)) {
            $searchTerm = strtolower(trim($searchTerm));
            $fallbackData = array_values(array_filter($fallbackData, function ($c) use ($searchTerm) {
                $t = strtolower($c['title'] ?? '');
                $d = strtolower($c['description'] ?? '');
                return strpos($t, $searchTerm) !== false || strpos($d, $searchTerm) !== false;
            }));
        }
        $total = count($fallbackData);
        $data = array_slice($fallbackData, $offset, $limit);
        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $offset ? (int) floor($offset / $limit) + 1 : 1,
                'per_page' => $limit,
                'total' => $total,
                'has_more' => ($offset + $limit) < $total
            ]
        ];
    }

    /**
     * Get published categories (MySQL: mart_categories).
     */
    public function getPublishedCategories(Request $request): JsonResponse
    {
        try {
            $request->validate(['limit' => 'nullable|integer|min:1|max:100']);
            $limit = (int) $request->input('limit', 50);
            $categories = $this->searchService->getPublishedCategories($limit);
            return response()->json([
                'success' => true,
                'message' => 'Published categories retrieved successfully',
                'data' => $categories,
                'count' => count($categories)
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Published categories error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred', 'data' => []], 500);
        }
    }

    /**
     * Search mart items (MySQL: mart_items).
     */
    public function searchMartItems(Request $request): JsonResponse
    {
        $startTime = microtime(true);
        $rateLimitKey = 'mart_items_search_' . md5($request->ip());

        try {
            if (!$this->rateLimitService->isAllowed($rateLimitKey, 60, 60)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rate limit exceeded.',
                    'rate_limit' => $this->rateLimitService->getInfo($rateLimitKey, 60)
                ], 429);
            }

            $request->validate([
                'search' => 'nullable|string|max:100',
                'category' => 'nullable|string|max:100',
                'subcategory' => 'nullable|string|max:100',
                'vendor' => 'nullable|string|max:100',
                'min_price' => 'nullable|numeric|min:0',
                'max_price' => 'nullable|numeric|min:0',
                'veg' => 'nullable|boolean',
                'isAvailable' => 'nullable|boolean',
                'isBestSeller' => 'nullable|boolean',
                'isFeature' => 'nullable|boolean',
                'page' => 'nullable|integer|min:1',
                'limit' => 'nullable|integer|min:1|max:100'
            ]);

            $filters = [];
            if ($request->filled('search')) $filters['search'] = $request->search;
            if ($request->filled('category')) $filters['category'] = $request->category;
            if ($request->filled('subcategory')) $filters['subcategory'] = $request->subcategory;
            if ($request->filled('vendor')) $filters['vendor'] = $request->vendor;
            if ($request->filled('min_price')) $filters['min_price'] = (float) $request->min_price;
            if ($request->filled('max_price')) $filters['max_price'] = (float) $request->max_price;
            if ($request->has('veg')) $filters['veg'] = (bool) $request->veg;
            if ($request->has('isAvailable')) $filters['isAvailable'] = (bool) $request->isAvailable;
            if ($request->has('isBestSeller')) $filters['isBestSeller'] = (bool) $request->isBestSeller;
            if ($request->has('isFeature')) $filters['isFeature'] = (bool) $request->isFeature;

            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);
            $offset = ($page - 1) * $limit;

            $result = $this->searchService->searchMartItems($filters, $limit, $offset);

            return response()->json([
                'success' => true,
                'message' => 'Mart items retrieved successfully',
                'data' => $result['data'],
                'pagination' => [
                    'current_page' => $result['current_page'],
                    'per_page' => $result['per_page'],
                    'total' => $result['total'],
                    'has_more' => $result['has_more']
                ],
                'filters_applied' => $result['filters_applied'],
                'response_time_ms' => round((microtime(true) - $startTime) * 1000, 2),
                'rate_limit' => $this->rateLimitService->getInfo($rateLimitKey, 60),
                'fallback' => false
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Mart items search error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'message' => 'Mart items retrieved with fallback data',
                'data' => $this->getFallbackMartItemsResponse($request),
                'pagination' => ['current_page' => 1, 'per_page' => 20, 'total' => 0, 'has_more' => false],
                'filters_applied' => [],
                'fallback' => true
            ], 200);
        }
    }

    /**
     * Get featured mart items (MySQL).
     */
    public function getFeaturedMartItems(Request $request): JsonResponse
    {
        $startTime = microtime(true);
        $rateLimitKey = 'featured_items_' . md5($request->ip());

        try {
            if (!$this->rateLimitService->isAllowed($rateLimitKey, 30, 60)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rate limit exceeded.',
                    'rate_limit' => $this->rateLimitService->getInfo($rateLimitKey, 60)
                ], 429);
            }

            $request->validate([
                'type' => 'nullable|string|in:best_seller,trending,featured,new,spotlight',
                'limit' => 'nullable|integer|min:1|max:50'
            ]);

            $type = $request->get('type', 'featured');
            $limit = (int) $request->get('limit', 20);
            $filters = ['isAvailable' => true];

            switch ($type) {
                case 'best_seller': $filters['isBestSeller'] = true; break;
                case 'trending': $filters['isTrending'] = true; break;
                case 'featured': $filters['isFeature'] = true; break;
                case 'new': $filters['isNew'] = true; break;
                case 'spotlight': $filters['isSpotlight'] = true; break;
            }

            $result = $this->searchService->searchMartItems($filters, $limit, 0);

            return response()->json([
                'success' => true,
                'message' => ucfirst($type) . ' items retrieved successfully',
                'data' => $result['data'],
                'type' => $type,
                'count' => count($result['data']),
                'response_time_ms' => round((microtime(true) - $startTime) * 1000, 2),
                'rate_limit' => $this->rateLimitService->getInfo($rateLimitKey, 60),
                'fallback' => false
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Featured items error: ' . $e->getMessage());
            return response()->json([
                'success' => true,
                'message' => 'Featured items retrieved with fallback data',
                'data' => [],
                'type' => $request->get('type', 'featured'),
                'count' => 0,
                'fallback' => true
            ], 200);
        }
    }

    private function getFallbackMartItemsResponse(Request $request): array
    {
        return [
            [
                'id' => 'fallback_item_1',
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice',
                'price' => 120,
                'disPrice' => 110,
                'photo' => '/img/pro1.jpg',
                'categoryTitle' => 'Beverages (Non-Alcoholic)',
                'subcategoryTitle' => 'Juices',
                'vendorTitle' => 'Jippy Mart',
                'isAvailable' => true,
                'isBestSeller' => false,
                'isFeature' => true,
                'veg' => true
            ]
        ];
    }

    /**
     * Health check (MySQL connectivity).
     */
    public function healthCheck(Request $request): JsonResponse
    {
        $startTime = microtime(true);
        try {
            \App\Models\MartCategory::limit(1)->count();
            $dbStatus = 'healthy';
        } catch (\Exception $e) {
            $dbStatus = 'unhealthy';
        }
        $responseTime = round((microtime(true) - $startTime) * 1000, 2);
        return response()->json([
            'status' => $dbStatus === 'healthy' ? 'healthy' : 'degraded',
            'timestamp' => now()->toISOString(),
            'services' => [
                'database' => $dbStatus,
            ],
            'response_time_ms' => $responseTime,
            'version' => '1.0.0'
        ], 200);
    }
}
