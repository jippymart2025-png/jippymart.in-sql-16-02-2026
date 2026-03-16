<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MartCategory;
use App\Models\MartSubcategory;
use App\Models\MartItem;
use App\Models\MartBanner;
use App\Models\Coupon;
use App\Models\Vendor;
use Carbon\Carbon;

class MartController extends Controller
{
    /**
     * Format a MartItem (or array) into the view product shape.
     */
    private function formatProductRow($item, bool $useModel = true): array
    {
        if ($useModel && $item instanceof MartItem) {
            $id = $item->id;
            $data = $item->getAttributes();
        } else {
            $id = $item['id'] ?? '';
            $data = $item;
        }
        $rating = $data['reviewSum'] ?? $data['rating'] ?? round(4.0 + (mt_rand() / mt_getrandmax()) * 1.0, 1);
        $reviews = $data['reviewCount'] ?? $data['reviews'] ?? mt_rand(10, 500);
        return [
            'id' => $id,
            'disPrice' => $data['disPrice'] ?? 0,
            'name' => $data['name'] ?? 'Product',
            'description' => $data['description'] ?? 'Product description',
            'grams' => $data['grams'] ?? '200g',
            'photo' => $data['photo'] ?? '',
            'price' => $data['price'] ?? 0,
            'rating' => $rating,
            'reviews' => $reviews,
            'section' => $data['section'] ?? 'General',
            'subcategoryTitle' => !empty($data['subcategoryTitle']) ? $data['subcategoryTitle'] : 'General',
            'categoryTitle' => $data['categoryTitle'] ?? 'Category',
            'brandTitle' => $data['brandTitle'] ?? '',
            'brandID' => $data['brandID'] ?? '',
        ];
    }

    public function index()
    {
        ini_set('memory_limit', '64M');
        set_time_limit(15);
        $startTime = microtime(true);

        try {
            \Log::info('MartController: Starting MySQL data fetch');

            // 1. Categories (limit 15)
            $categories = MartCategory::where('publish', true)
                ->limit(15)
                ->get();
            $categoryData = $categories->map(function ($c) {
                return [
                    'id' => $c->id,
                    'title' => $c->title ?? 'No Title',
                    'photo' => $c->photo ?? '/img/pro1.jpg',
                    'subcategories' => [],
                ];
            })->toArray();
            $categoryIds = array_column($categoryData, 'id');

            // 2. Subcategories (limit 30), grouped by parent
            $subcategories = MartSubcategory::where('publish', true)
                ->whereIn('parent_category_id', $categoryIds)
                ->limit(30)
                ->get();
            $subcategoriesByParent = [];
            foreach ($subcategories as $sub) {
                $parentId = $sub->parent_category_id ?? null;
                if ($parentId && in_array($parentId, $categoryIds)) {
                    $subcategoriesByParent[$parentId][] = [
                        'id' => $sub->id,
                        'title' => $sub->title ?? 'No Title',
                        'photo' => $sub->photo ?? '/img/pro1.jpg',
                    ];
                }
            }
            foreach ($categoryData as &$cat) {
                $cat['subcategories'] = $subcategoriesByParent[$cat['id']] ?? [];
            }
            usort($categoryData, function ($a, $b) {
                return (count($b['subcategories'] ?? [])) <=> (count($a['subcategories'] ?? []));
            });

            // 3. All published items (single query, limit 50)
            $allItemsModels = MartItem::where('publish', true)->limit(50)->get();
            $allItems = $allItemsModels->map(function ($doc) {
                return ['model' => $doc, 'data' => $doc->getAttributes()];
            })->all();

            // Spotlight
            $products = [];
            foreach ($allItems as $item) {
                $data = $item['data'];
                if (($data['isSpotlight'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $products[] = $this->formatProductRow(array_merge($data, ['id' => $item['model']->id]), false);
                }
            }

            // Featured
            $featuredProducts = [];
            foreach ($allItems as $item) {
                $data = $item['data'];
                if (($data['isFeature'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $featuredProducts[] = $this->formatProductRow(array_merge($data, ['id' => $item['model']->id]), false);
                }
            }

            // Trending
            $trendingProducts = [];
            foreach ($allItems as $item) {
                $data = $item['data'];
                if (($data['isTrending'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $trendingProducts[] = $this->formatProductRow(array_merge($data, ['id' => $item['model']->id]), false);
                }
            }

            // Banners (top, published)
            $banners = MartBanner::where('position', 'top')
                ->where('is_publish', true)
                ->orderBy('set_order')
                ->get()
                ->map(function ($b) {
                    return [
                        'id' => $b->id,
                        'title' => $b->title ?? '',
                        'text' => $b->text ?? '',
                        'description' => $b->description ?? '',
                        'photo' => $b->photo ?? '',
                        'redirect_type' => $b->redirect_type ?? 'none',
                        'productId' => $b->productId ?? null,
                        'external_link' => $b->external_link ?? null,
                        'position' => $b->position ?? 'top',
                        'set_order' => $b->set_order ?? 0,
                        'is_publish' => $b->is_publish ?? false,
                    ];
                })
                ->toArray();

            // Best Seller
            $bestSellerProducts = [];
            foreach ($allItems as $item) {
                $data = $item['data'];
                if (($data['isBestSeller'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $bestSellerProducts[] = $this->formatProductRow(array_merge($data, ['id' => $item['model']->id]), false);
                }
            }

            // Sections (from subcategories)
            $sections = [];
            $seenSubcategories = [];
            foreach ($subcategories as $sub) {
                $sectionName = $sub->section ?? 'Others';
                $subcategoryId = $sub->id ?? null;
                if (!$subcategoryId) continue;
                $key = $sectionName . '_' . $subcategoryId;
                if (isset($seenSubcategories[$key])) continue;
                $seenSubcategories[$key] = true;
                if (!isset($sections[$sectionName])) {
                    $sections[$sectionName] = [];
                }
                $sections[$sectionName][] = [
                    'id' => $subcategoryId,
                    'title' => $sub->title ?? 'No Title',
                    'photo' => $sub->photo ?? '/img/pro1.jpg',
                ];
            }
            uasort($sections, function ($a, $b) {
                return count($b) <=> count($a);
            });

            // Steal of moment, New arrival, Seasonal
            $stealOfMomentProducts = [];
            $newArrivalProducts = [];
            $seasonalProducts = [];
            foreach ($allItems as $item) {
                $data = $item['data'];
                $id = $item['model']->id;
                $row = array_merge($data, ['id' => $id]);
                if (($data['isStealOfMoment'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $stealOfMomentProducts[] = $this->formatProductRow($row, false);
                }
                if (($data['isNew'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $newArrivalProducts[] = $this->formatProductRow($row, false);
                }
                if (($data['isSeasonal'] ?? false) && ($data['isAvailable'] ?? false)) {
                    $seasonalProducts[] = $this->formatProductRow($row, false);
                }
            }

            // Items by section
            $itemsBySection = [];
            foreach ($allItems as $item) {
                $data = $item['data'];
                if (!($data['isAvailable'] ?? false) || !($data['publish'] ?? false)) {
                    continue;
                }
                $sectionName = $data['section'] ?? 'Others';
                if (!isset($itemsBySection[$sectionName])) {
                    $itemsBySection[$sectionName] = [];
                }
                if (count($itemsBySection[$sectionName]) < 20) {
                    $itemsBySection[$sectionName][] = array_merge(
                        $this->formatProductRow(array_merge($data, ['id' => $item['model']->id]), false),
                        [
                            'isBestSeller' => $data['isBestSeller'] ?? false,
                            'isFeature' => $data['isFeature'] ?? false,
                            'isSpotlight' => $data['isSpotlight'] ?? false,
                            'isNew' => $data['isNew'] ?? false,
                            'veg' => $data['veg'] ?? true,
                            'nonveg' => $data['nonveg'] ?? false,
                            'quantity' => $data['quantity'] ?? 0,
                            'vendorID' => $data['vendorID'] ?? '',
                            'vendorTitle' => $data['vendorTitle'] ?? '',
                            'reviewSum' => $data['reviewSum'] ?? '',
                            'reviewCount' => $data['reviewCount'] ?? '',
                        ]
                    );
                }
            }
            foreach ($itemsBySection as &$sectionItems) {
                usort($sectionItems, function ($a, $b) {
                    return strcmp($a['name'], $b['name']);
                });
            }

            $executionTime = round((microtime(true) - $startTime) * 1000, 2);
            \Log::info("Mart data loaded in {$executionTime}ms: " . count($categoryData) . " categories, " . count($products) . " spotlight, " . count($featuredProducts) . " featured, " . count($banners) . " banners, " . count($itemsBySection) . " sections");

            $seoData = [
                'title' => 'JippyMart - Fresh Groceries & Daily Essentials Delivered',
                'description' => 'Order fresh groceries, medicines, and daily essentials online. Fast delivery to your doorstep with quality guarantee.'
            ];

            return view('mart.index', [
                'categories' => $categoryData,
                'spotlight' => $products,
                'featured' => $featuredProducts,
                'banners' => $banners,
                'sections' => $sections,
                'itemsBySection' => $itemsBySection,
                'trendingProducts' => $trendingProducts,
                'bestSellerProducts' => $bestSellerProducts,
                'stealOfMomentProducts' => $stealOfMomentProducts,
                'newArrivalProducts' => $newArrivalProducts,
                'seasonalProducts' => $seasonalProducts,
                'seoData' => $seoData
            ]);
        } catch (\Exception $e) {
            \Log::error('MartController index error: ' . $e->getMessage());
            return $this->getFallbackData();
        }
    }

    public function allItems(Request $request)
    {
        try {
            $categoryFilter = $request->get('category', '');
            $subcategoryFilter = $request->get('subcategory', '');
            $brandFilter = $request->get('brand', '');
            $brandIdFilter = $request->get('brandId', '');
            $priceMin = $request->get('price_min', '');
            $priceMax = $request->get('price_max', '');
            $sortBy = $request->get('sort', 'name');
            $search = $request->get('search', '');

            $query = MartItem::where('publish', true)->where('isAvailable', true);

            if (!empty($categoryFilter)) {
                $query->whereRaw('LOWER(categoryTitle) = ?', [strtolower($categoryFilter)]);
            }
            if (!empty($subcategoryFilter)) {
                $query->whereRaw('LOWER(subcategoryTitle) = ?', [strtolower($subcategoryFilter)]);
            }
            if (!empty($brandIdFilter)) {
                $query->where('brandID', $brandIdFilter);
            }
            if (!empty($brandFilter)) {
                $query->whereRaw('LOWER(brandTitle) = ?', [strtolower($brandFilter)]);
            }
            if (!empty($search)) {
                $term = '%' . $search . '%';
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(name) LIKE ?', [strtolower($term)])
                        ->orWhereRaw('LOWER(description) LIKE ?', [strtolower($term)])
                        ->orWhereRaw('LOWER(brandTitle) LIKE ?', [strtolower($term)]);
                });
            }
            if ($priceMin !== '') {
                $query->where('price', '>=', (float) $priceMin);
            }
            if ($priceMax !== '') {
                $query->where('price', '<=', (float) $priceMax);
            }

            switch ($sortBy) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'rating':
                    $query->orderBy('reviewSum', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
                    break;
            }

            $itemsCollection = $query->get();
            $items = $itemsCollection->map(function ($item) {
                return [
                    'id' => $item->id,
                    'disPrice' => $item->disPrice ?? 0,
                    'name' => $item->name ?? 'Product',
                    'description' => $item->description ?? 'Product description',
                    'grams' => $item->grams ?? '200g',
                    'photo' => $item->photo ?? '',
                    'price' => $item->price ?? 0,
                    'section' => $item->section ?? 'General',
                    'subcategoryTitle' => !empty($item->subcategoryTitle) ? $item->subcategoryTitle : 'General',
                    'categoryTitle' => $item->categoryTitle ?? 'Category',
                    'isBestSeller' => $item->isBestSeller ?? false,
                    'isFeature' => $item->isFeature ?? false,
                    'isSpotlight' => $item->isSpotlight ?? false,
                    'isNew' => $item->isNew ?? false,
                    'veg' => $item->veg ?? true,
                    'nonveg' => $item->nonveg ?? false,
                    'quantity' => $item->quantity ?? 0,
                    'vendorID' => $item->vendorID ?? '',
                    'vendorTitle' => $item->vendorTitle ?? '',
                    'brandID' => $item->brandID ?? '',
                    'brandTitle' => $item->brandTitle ?? '',
                    'reviewSum' => $item->reviewSum ?? 0,
                    'reviewCount' => $item->reviewCount ?? 0,
                ];
            })->toArray();

            $allBrands = MartItem::where('publish', true)
                ->where('isAvailable', true)
                ->whereNotNull('brandTitle')
                ->where('brandTitle', '!=', '')
                ->distinct()
                ->pluck('brandTitle', 'brandTitle')
                ->toArray();
            ksort($allBrands);

            $categories = MartCategory::where('publish', true)
                ->get()
                ->map(fn ($c) => ['id' => $c->id, 'title' => $c->title ?? 'No Title'])
                ->toArray();

            $subcategories = MartSubcategory::where('publish', true)
                ->get()
                ->map(fn ($s) => [
                    'id' => $s->id,
                    'title' => $s->title ?? 'No Title',
                    'parent_category_title' => $s->parent_category_title ?? '',
                ])
                ->toArray();

            \Log::info("All items loaded: " . count($items) . " items with filters applied");

            return view('mart.all-items', [
                'items' => $items,
                'categories' => $categories,
                'subcategories' => $subcategories,
                'brands' => array_values($allBrands),
                'filters' => [
                    'category' => $categoryFilter,
                    'subcategory' => $subcategoryFilter,
                    'brand' => $brandFilter,
                    'brandId' => $brandIdFilter,
                    'price_min' => $priceMin,
                    'price_max' => $priceMax,
                    'sort' => $sortBy,
                    'search' => $search,
                ],
                'totalItems' => count($items),
            ]);
        } catch (\Exception $e) {
            \Log::error('MartController allItems error: ' . $e->getMessage());
            return view('mart.all-items', [
                'items' => [],
                'categories' => [],
                'subcategories' => [],
                'brands' => [],
                'filters' => [
                    'category' => '',
                    'subcategory' => '',
                    'brand' => '',
                    'brandId' => '',
                    'price_min' => '',
                    'price_max' => '',
                    'sort' => 'name',
                    'search' => '',
                ],
                'totalItems' => 0,
            ]);
        }
    }

    public function itemsBySubcategory($subcategoryTitle)
    {
        try {
            $categoryTitle = MartSubcategory::where('publish', true)
                ->where('title', $subcategoryTitle)
                ->value('parent_category_title');

            if (empty($categoryTitle)) {
                $sample = MartItem::where('publish', true)
                    ->where('isAvailable', true)
                    ->where('subcategoryTitle', $subcategoryTitle)
                    ->first();
                $categoryTitle = $sample ? ($sample->categoryTitle ?? '') : '';
            }

            $itemsCollection = MartItem::where('publish', true)
                ->where('isAvailable', true)
                ->where('subcategoryTitle', $subcategoryTitle)
                ->orderBy('name')
                ->get();

            $items = $itemsCollection->map(function ($item) {
                return [
                    'id' => $item->id,
                    'disPrice' => $item->disPrice ?? 0,
                    'name' => $item->name ?? 'Product',
                    'description' => $item->description ?? 'Product description',
                    'grams' => $item->grams ?? '200g',
                    'photo' => $item->photo ?? '',
                    'price' => $item->price ?? 0,
                    'section' => $item->section ?? 'General',
                    'subcategoryTitle' => $item->subcategoryTitle ?? 'category',
                    'categoryTitle' => $item->categoryTitle ?? 'Category',
                    'isBestSeller' => $item->isBestSeller ?? false,
                    'isFeature' => $item->isFeature ?? false,
                    'isSpotlight' => $item->isSpotlight ?? false,
                    'isNew' => $item->isNew ?? false,
                    'veg' => $item->veg ?? true,
                    'nonveg' => $item->nonveg ?? false,
                    'quantity' => $item->quantity ?? 0,
                    'vendorID' => $item->vendorID ?? '',
                    'vendorTitle' => $item->vendorTitle ?? '',
                    'brandID' => $item->brandID ?? '',
                    'brandTitle' => $item->brandTitle ?? '',
                    'reviewSum' => $item->reviewSum ?? '',
                    'reviewCount' => $item->reviewCount ?? '',
                ];
            })->toArray();

            \Log::info("Items loaded for subcategory '{$subcategoryTitle}': " . count($items) . " items");

            $subcategories = $this->getSubcategoriesForSidebar($categoryTitle, $subcategoryTitle);

            return view('mart.item-by-category', [
                'items' => $items,
                'subcategoryTitle' => $subcategoryTitle,
                'categoryTitle' => $categoryTitle,
                'subcategories' => $subcategories,
            ]);
        } catch (\Exception $e) {
            \Log::error('MartController itemsBySubcategory error: ' . $e->getMessage());
            return view('mart.item-by-category', [
                'items' => [],
                'subcategoryTitle' => $subcategoryTitle ?? '',
                'categoryTitle' => '',
                'subcategories' => [],
            ]);
        }
    }

    /**
     * Get subcategories for sidebar with item counts (MySQL).
     */
    private function getSubcategoriesForSidebar(string $categoryTitle, string $currentSubcategoryTitle): array
    {
        if (empty($categoryTitle)) {
            return [];
        }

        $subs = MartSubcategory::where('publish', true)
            ->where('parent_category_title', $categoryTitle)
            ->get();

        $subcategoryTitles = $subs->pluck('title')->filter()->toArray();
        $itemCounts = $this->getSubcategoryItemCounts($subcategoryTitles);

        $subcategories = $subs->map(function ($sub) use ($currentSubcategoryTitle, $itemCounts) {
            return [
                'id' => $sub->id,
                'title' => $sub->title ?? 'No Title',
                'photo' => $sub->photo ?? '/img/pro1.jpg',
                'isActive' => ($sub->title ?? '') === $currentSubcategoryTitle,
                'itemCount' => $itemCounts[$sub->title] ?? 0,
            ];
        })->toArray();

        usort($subcategories, function ($a, $b) {
            $cmp = ($b['itemCount'] ?? 0) <=> ($a['itemCount'] ?? 0);
            return $cmp !== 0 ? $cmp : strcmp($a['title'], $b['title']);
        });

        return $subcategories;
    }

    /**
     * Get item counts per subcategory (MySQL).
     */
    private function getSubcategoryItemCounts(array $subcategoryTitles): array
    {
        if (empty($subcategoryTitles)) {
            return [];
        }

        $counts = MartItem::where('publish', true)
            ->where('isAvailable', true)
            ->whereIn('subcategoryTitle', $subcategoryTitles)
            ->selectRaw('subcategoryTitle, COUNT(*) as cnt')
            ->groupBy('subcategoryTitle')
            ->pluck('cnt', 'subcategoryTitle')
            ->toArray();

        $result = [];
        foreach ($subcategoryTitles as $title) {
            $result[$title] = (int) ($counts[$title] ?? 0);
        }
        return $result;
    }

    public function search(Request $request)
    {
        try {
            $query = $request->get('q', '');
            $type = $request->get('type', 'search');

            if ($type === 'suggestions') {
                if (strlen($query) < 2) {
                    return response()->json([]);
                }
                return response()->json($this->getSearchSuggestions($query));
            }

            if (empty($query)) {
                return view('mart.search-results', [
                    'items' => [],
                    'query' => '',
                    'totalResults' => 0,
                ]);
            }

            $items = $this->getSearchResults($query);
            \Log::info("Search completed for query '{$query}': " . count($items) . " items found");

            return view('mart.search-results', [
                'items' => $items,
                'query' => $query,
                'totalResults' => count($items),
            ]);
        } catch (\Exception $e) {
            \Log::error('MartController search error: ' . $e->getMessage());
            if ($request->get('type') === 'suggestions') {
                return response()->json([]);
            }
            return view('mart.search-results', [
                'items' => [],
                'query' => $request->get('q', ''),
                'totalResults' => 0,
            ]);
        }
    }

    /**
     * Get search results for products (MySQL).
     */
    private function getSearchResults(string $query): array
    {
        $term = '%' . strtolower($query) . '%';
        $items = MartItem::where('publish', true)
            ->where('isAvailable', true)
            ->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(categoryTitle) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(subcategoryTitle) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(section) LIKE ?', [$term]);
            })
            ->orderBy('name')
            ->get();

        return $items->map(function ($item) {
            return [
                'id' => $item->id,
                'disPrice' => $item->disPrice ?? 0,
                'name' => $item->name ?? 'Product',
                'description' => $item->description ?? 'Product description',
                'grams' => $item->grams ?? '200g',
                'photo' => $item->photo ?? '',
                'price' => $item->price ?? 0,
                'section' => $item->section ?? 'General',
                'subcategoryTitle' => $item->subcategoryTitle ?? 'category',
                'categoryTitle' => $item->categoryTitle ?? 'Category',
                'isBestSeller' => $item->isBestSeller ?? false,
                'isFeature' => $item->isFeature ?? false,
                'isSpotlight' => $item->isSpotlight ?? false,
                'isNew' => $item->isNew ?? false,
                'veg' => $item->veg ?? true,
                'nonveg' => $item->nonveg ?? false,
                'quantity' => $item->quantity ?? 0,
                'vendorID' => $item->vendorID ?? '',
                'vendorTitle' => $item->vendorTitle ?? '',
                'reviewSum' => $item->reviewSum ?? '',
                'reviewCount' => $item->reviewCount ?? '',
            ];
        })->toArray();
    }

    /**
     * Get search suggestions for autocomplete (MySQL).
     */
    private function getSearchSuggestions(string $query): array
    {
        $searchQuery = strtolower($query);
        $suggestions = [];
        $seen = [];

        $items = MartItem::where('publish', true)
            ->where('isAvailable', true)
            ->limit(500)
            ->get();

        foreach ($items as $item) {
            $name = strtolower($item->name ?? '');
            $categoryTitle = strtolower($item->categoryTitle ?? '');
            $subcategoryTitle = strtolower($item->subcategoryTitle ?? '');

            if (strpos($name, $searchQuery) === 0 && !in_array($name, $seen)) {
                $suggestions[] = [
                    'text' => $item->name,
                    'type' => 'product',
                    'category' => $item->categoryTitle ?? '',
                    'subcategory' => $item->subcategoryTitle ?? ''
                ];
                $seen[] = $name;
            }
            if (strpos($categoryTitle, $searchQuery) === 0 && !in_array($categoryTitle, $seen)) {
                $suggestions[] = [
                    'text' => $item->categoryTitle,
                    'type' => 'category',
                    'category' => $item->categoryTitle ?? '',
                    'subcategory' => ''
                ];
                $seen[] = $categoryTitle;
            }
            if (strpos($subcategoryTitle, $searchQuery) === 0 && !in_array($subcategoryTitle, $seen)) {
                $suggestions[] = [
                    'text' => $item->subcategoryTitle,
                    'type' => 'subcategory',
                    'category' => $item->categoryTitle ?? '',
                    'subcategory' => $item->subcategoryTitle ?? ''
                ];
                $seen[] = $subcategoryTitle;
            }
            if (count($suggestions) >= 10) {
                break;
            }
        }

        usort($suggestions, function ($a, $b) {
            $typeOrder = ['product' => 0, 'category' => 1, 'subcategory' => 2];
            return $typeOrder[$a['type']] <=> $typeOrder[$b['type']];
        });

        return array_slice($suggestions, 0, 8);
    }

    /**
     * Fetch mart coupons (MySQL).
     */
    public function getMartCoupons()
    {
        try {
            $now = Carbon::now();
            $coupons = Coupon::where('cType', 'mart')
                ->where('isEnabled', true)
                ->where('isPublic', true)
                ->where(function ($q) use ($now) {
                    $q->whereNull('expiresAt')->orWhere('expiresAt', '>=', $now);
                })
                ->get()
                ->map(function ($c) {
                    return [
                        'id' => $c->id,
                        'code' => $c->code ?? '',
                        'description' => $c->description ?? '',
                        'discount' => $c->discount ?? 0,
                        'discountType' => $c->discountType ?? 'Fix Price',
                        'item_value' => $c->item_value ?? 0,
                        'expiresAt' => $c->expiresAt ?? null,
                        'image' => $c->image ?? '',
                        'usageLimit' => $c->usageLimit ?? 0,
                        'usedCount' => $c->usedCount ?? 0,
                    ];
                })
                ->sortByDesc('discount')
                ->values()
                ->toArray();

            return response()->json([
                'status' => true,
                'coupons' => $coupons
            ]);
        } catch (\Exception $e) {
            \Log::error('MartController getMartCoupons error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch coupons',
                'coupons' => []
            ]);
        }
    }

    /**
     * Apply mart coupon (MySQL).
     */
    public function applyMartCoupon(Request $request)
    {
        try {
            $couponCode = $request->input('coupon_code');
            $cartTotal = (float) $request->input('cart_total', 0);

            if (!$couponCode) {
                return response()->json([
                    'status' => false,
                    'message' => 'Coupon code is required'
                ]);
            }

            $coupon = Coupon::where('code', $couponCode)
                ->where('cType', 'mart')
                ->where('isEnabled', true)
                ->where('isPublic', true)
                ->where(function ($q) {
                    $q->whereNull('expiresAt')->orWhere('expiresAt', '>=', Carbon::now());
                })
                ->first();

            if (!$coupon) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or expired coupon code'
                ]);
            }

            $minOrderValue = (float) ($coupon->item_value ?? 0);
            if ($cartTotal < $minOrderValue) {
                return response()->json([
                    'status' => false,
                    'message' => "Minimum order value of ₹{$minOrderValue} required for this coupon"
                ]);
            }

            $usageLimit = (int) ($coupon->usageLimit ?? 0);
            $usedCount = (int) ($coupon->usedCount ?? 0);
            if ($usageLimit > 0 && $usedCount >= $usageLimit) {
                return response()->json([
                    'status' => false,
                    'message' => 'This coupon has reached its usage limit'
                ]);
            }

            $discount = (float) ($coupon->discount ?? 0);
            $discountType = $coupon->discountType ?? 'Fix Price';

            if ($discountType === 'Percentage') {
                $discountAmount = ($cartTotal * $discount) / 100;
            } else {
                $discountAmount = $discount;
            }

            if ($discountAmount > $cartTotal) {
                $discountAmount = $cartTotal;
            }

            return response()->json([
                'status' => true,
                'message' => 'Coupon applied successfully',
                'coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'discount' => $discount,
                    'discountType' => $discountType,
                    'discountAmount' => $discountAmount,
                    'description' => $coupon->description ?? ''
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('MartController applyMartCoupon error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to apply coupon'
            ]);
        }
    }

    /**
     * Get fallback data when database is unavailable or error occurs
     */
    private function getFallbackData()
    {
        \Log::info('Using fallback data due to database unavailability or error');

        // SEO data removed for performance optimization
        $seoData = [
            'title' => 'JippyMart - Fresh Groceries & Daily Essentials Delivered',
            'description' => 'Order fresh groceries, medicines, and daily essentials online. Fast delivery to your doorstep with quality guarantee.'
        ];

        return view('mart.index', [
            'categories' => [
                [
                    'id' => 'fallback-1',
                    'title' => 'Groceries',
                    'photo' => '/img/pro1.jpg',
                    'subcategories' => [
                        ['id' => 'sub-1', 'title' => 'Fruits & Vegetables', 'photo' => '/img/pro1.jpg'],
                        ['id' => 'sub-2', 'title' => 'Dairy Products', 'photo' => '/img/pro1.jpg'],
                    ]
                ],
                [
                    'id' => 'fallback-2',
                    'title' => 'Household',
                    'photo' => '/img/pro1.jpg',
                    'subcategories' => [
                        ['id' => 'sub-3', 'title' => 'Cleaning Supplies', 'photo' => '/img/pro1.jpg'],
                        ['id' => 'sub-4', 'title' => 'Personal Care', 'photo' => '/img/pro1.jpg'],
                    ]
                ]
            ],
            'spotlight' => [
                [
                    'id' => 'spot-1',
                    'name' => 'Fresh Apples',
                    'price' => 150,
                    'disPrice' => 120,
                    'photo' => '/img/pro1.jpg',
                    'rating' => 4.5,
                    'reviews' => 100,
                    'grams' => '1kg',
                    'description' => 'Fresh and juicy apples',
                    'subcategoryTitle' => 'Fruits'
                ]
            ],
            'featured' => [],
            'banners' => [
                [
                    'id' => 'banner-1',
                    'title' => 'Welcome to JippyMart',
                    'text' => 'Your one-stop shop for all needs',
                    'photo' => '/img/banner.jpg',
                    'position' => 'top',
                    'set_order' => 1
                ]
            ],
            'sections' => [
                'Fresh' => [
                    ['id' => 'fresh-1', 'title' => 'Fruits', 'photo' => '/img/pro1.jpg'],
                    ['id' => 'fresh-2', 'title' => 'Vegetables', 'photo' => '/img/pro1.jpg'],
                ],
                'Household' => [
                    ['id' => 'house-1', 'title' => 'Cleaning', 'photo' => '/img/pro1.jpg'],
                ]
            ],
            'trendingProducts' => [],
            'bestSellerProducts' => [],
            'stealOfMomentProducts' => [],
            'newArrivalProducts' => [],
            'seasonalProducts' => [],
            'itemsBySection' => [
                'Fresh' => [
                    [
                        'id' => 'fresh-1',
                        'name' => 'Fresh Apples',
                        'price' => 150,
                        'disPrice' => 120,
                        'photo' => '/img/pro1.jpg',
                        'rating' => 4.5,
                        'reviews' => 100,
                        'grams' => '1kg',
                        'description' => 'Fresh and juicy apples',
                        'section' => 'Fresh',
                        'subcategoryTitle' => 'Fruits',
                        'categoryTitle' => 'Groceries'
                    ],
                    [
                        'id' => 'fresh-2',
                        'name' => 'Organic Bananas',
                        'price' => 80,
                        'disPrice' => 70,
                        'photo' => '/img/pro1.jpg',
                        'rating' => 4.3,
                        'reviews' => 85,
                        'grams' => '500g',
                        'description' => 'Organic bananas',
                        'section' => 'Fresh',
                        'subcategoryTitle' => 'Fruits',
                        'categoryTitle' => 'Groceries'
                    ]
                ],
                'Household' => [
                    [
                        'id' => 'house-1',
                        'name' => 'Dish Soap',
                        'price' => 120,
                        'disPrice' => 100,
                        'photo' => '/img/pro1.jpg',
                        'rating' => 4.2,
                        'reviews' => 150,
                        'grams' => '500ml',
                        'description' => 'Effective dish cleaning soap',
                        'section' => 'Household',
                        'subcategoryTitle' => 'Cleaning',
                        'categoryTitle' => 'Household'
                    ]
                ]
            ],
            'seoData' => $seoData
        ]);
    }

    /**
     * Handle banner redirect - Fast redirect to all-items with search
     */
    public function bannerRedirect($bannerTitle)
    {
        try {
            // Fast redirect to all-items with search parameter
            return redirect()->route('mart.all.items', [
                'search' => $bannerTitle
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in bannerRedirect: ' . $e->getMessage());
            return redirect()->route('mart.all.items');
        }
    }

    /**
     * Check if mart is available in the given zone (vendors with vType = 'mart' and zoneID = zone_id).
     * Returns JSON: { "mart_available": true|false }
     */
    public function checkZone(Request $request)
    {
        $zoneId = $request->get('zone_id', '');
        $martAvailable = Vendor::hasMartInZone((string) $zoneId);
        return response()->json([
            'mart_available' => $martAvailable,
        ]);
    }
}
