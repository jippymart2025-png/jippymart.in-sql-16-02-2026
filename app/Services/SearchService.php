<?php

namespace App\Services;

use App\Models\MartCategory;
use App\Models\MartItem;
use App\Models\Vendor;
use App\Models\VendorProduct;

class SearchService
{
    /**
     * Search mart categories with optional term, pagination.
     */
    public function searchCategories(string $searchTerm = '', int $limit = 20, int $offset = 0): array
    {
        $query = MartCategory::where('publish', true);

        if ($searchTerm !== '') {
            $term = strtolower(trim($searchTerm));
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(title) LIKE ?', ['%' . $term . '%'])
                    ->orWhereRaw('LOWER(description) LIKE ?', ['%' . $term . '%']);
            });
        }

        $query->orderBy('section_order')->orderBy('category_order');
        $total = $query->count();
        $items = $query->offset($offset)->limit($limit)->get();

        $data = $items->map(function ($c) {
            return [
                'id' => $c->id,
                'title' => $c->title ?? '',
                'description' => $c->description ?? '',
                'photo' => $c->photo ?? '',
                'section' => $c->section ?? '',
                'category_order' => (int) ($c->category_order ?? 0),
                'section_order' => (int) ($c->section_order ?? 0),
                'show_in_homepage' => (bool) ($c->show_in_homepage ?? false),
            ];
        })->toArray();

        return [
            'data' => $data,
            'total' => $total,
            'has_more' => ($offset + $limit) < $total,
            'current_page' => $offset ? (int) floor($offset / $limit) + 1 : 1,
            'per_page' => $limit,
        ];
    }

    /**
     * Get published categories (e.g. for homepage), optionally show_in_homepage only.
     */
    public function getPublishedCategories(int $limit = 50): array
    {
        $items = MartCategory::where('publish', true)
            ->orderBy('section_order')
            ->orderBy('category_order')
            ->limit($limit)
            ->get();

        return $items->map(function ($c) {
            return [
                'id' => $c->id,
                'title' => $c->title ?? '',
                'description' => $c->description ?? '',
                'photo' => $c->photo ?? '',
                'section' => $c->section ?? '',
                'category_order' => (int) ($c->category_order ?? 0),
                'section_order' => (int) ($c->section_order ?? 0),
            ];
        })->toArray();
    }

    /**
     * Search mart items with filters; returns formatted array.
     */
    public function searchMartItems(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $query = MartItem::where('publish', true);

        if (!empty($filters['search'])) {
            $term = '%' . strtolower($filters['search']) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(categoryTitle) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(subcategoryTitle) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(vendorTitle) LIKE ?', [$term]);
            });
        }
        if (!empty($filters['category'])) {
            $query->whereRaw('LOWER(categoryTitle) = ?', [strtolower($filters['category'])]);
        }
        if (!empty($filters['subcategory'])) {
            $query->whereRaw('LOWER(subcategoryTitle) = ?', [strtolower($filters['subcategory'])]);
        }
        if (!empty($filters['vendor'])) {
            $query->whereRaw('LOWER(vendorTitle) = ?', [strtolower($filters['vendor'])]);
        }
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $query->where('price', '>=', (float) $filters['min_price']);
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $query->where('price', '<=', (float) $filters['max_price']);
        }
        if (isset($filters['veg'])) {
            $query->where('veg', (bool) $filters['veg']);
        }
        if (isset($filters['isAvailable'])) {
            $query->where('isAvailable', (bool) $filters['isAvailable']);
        }
        if (isset($filters['isBestSeller'])) {
            $query->where('isBestSeller', (bool) $filters['isBestSeller']);
        }
        if (isset($filters['isFeature'])) {
            $query->where('isFeature', (bool) $filters['isFeature']);
        }
        if (isset($filters['isTrending'])) {
            $query->where('isTrending', (bool) $filters['isTrending']);
        }
        if (isset($filters['isNew'])) {
            $query->where('isNew', (bool) $filters['isNew']);
        }
        if (isset($filters['isSpotlight'])) {
            $query->where('isSpotlight', (bool) $filters['isSpotlight']);
        }

        $total = $query->count();
        $items = $query->offset($offset)->limit($limit)->get();

        $data = $items->map(function ($item) {
            return $this->formatMartItem($item);
        })->toArray();

        return [
            'data' => $data,
            'total' => $total,
            'has_more' => ($offset + $limit) < $total,
            'current_page' => $offset ? (int) floor($offset / $limit) + 1 : 1,
            'per_page' => $limit,
            'filters_applied' => $filters,
        ];
    }

    private function formatMartItem(MartItem $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name ?? '',
            'description' => $item->description ?? '',
            'price' => (float) ($item->price ?? 0),
            'disPrice' => (float) ($item->disPrice ?? 0),
            'photo' => $item->photo ?? '',
            'categoryID' => $item->categoryID ?? '',
            'categoryTitle' => $item->categoryTitle ?? '',
            'subcategoryID' => $item->subcategoryID ?? '',
            'subcategoryTitle' => $item->subcategoryTitle ?? '',
            'vendorID' => $item->vendorID ?? '',
            'vendorTitle' => $item->vendorTitle ?? '',
            'section' => $item->section ?? '',
            'veg' => (bool) ($item->veg ?? false),
            'nonveg' => (bool) ($item->nonveg ?? false),
            'isAvailable' => (bool) ($item->isAvailable ?? false),
            'isBestSeller' => (bool) ($item->isBestSeller ?? false),
            'isFeature' => (bool) ($item->isFeature ?? false),
            'isNew' => (bool) ($item->isNew ?? false),
            'isTrending' => (bool) ($item->isTrending ?? false),
            'isSpotlight' => (bool) ($item->isSpotlight ?? false),
            'takeawayOption' => (bool) ($item->takeawayOption ?? false),
        ];
    }

    /**
     * Get vendor IDs in zone (for search page). Uses zoneID column.
     */
    public function getVendorIdsInZone(string $zoneId): array
    {
        return Vendor::where('publish', 1)->restaurant()->inZone($zoneId)->pluck('id')->toArray();
    }

    /**
     * Get products for vendors in zone (for search page).
     */
    public function getProductsInZone(string $zoneId, int $limit = 500): array
    {
        $vendorIds = $this->getVendorIdsInZone($zoneId);
        if (empty($vendorIds)) {
            return [];
        }

        $products = VendorProduct::where('publish', 1)
            ->whereIn('vendorID', $vendorIds)
            ->limit($limit)
            ->get();

        return $products->map(function ($p) {
            return array_merge($p->toArray(), [
                'id' => $p->id,
                'vendorID' => $p->vendorID,
                'name' => $p->name ?? '',
                'price' => (float) ($p->price ?? 0),
                'disPrice' => (float) ($p->disPrice ?? 0),
                'photo' => $p->photo ?? '',
                'takeawayOption' => (bool) ($p->takeawayOption ?? false),
                'item_attribute' => $p->item_attribute,
            ]);
        })->toArray();
    }
}
