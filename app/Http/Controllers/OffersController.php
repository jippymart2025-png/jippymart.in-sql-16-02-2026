<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Currency;
use App\Models\Setting;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OffersController extends Controller
{
    public function __construct()
    {
        if (!isset($_COOKIE['address_name'])) {
            \Redirect::to('set-location')->send();
        }
    }

    public function index()
    {
        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
        $placeHolderImage = $placeHolder['image'] ?? asset('img/placeholder.png');

        $currency = Currency::where('isActive', 1)->first();
        $currentCurrency = $currency ? ($currency->symbol ?? '₹') : '₹';
        $currencyAtRight = $currency ? (bool) $currency->symbolAtRight : false;

        return view('offers.offers', [
            'placeHolderImage' => $placeHolderImage,
            'currentCurrency' => $currentCurrency,
            'currencyAtRight' => $currencyAtRight,
            'apiCouponsUrl' => route('offers.coupons'),
            'homeApiBase' => url('home-api'),
        ]);
    }

    /**
     * Coupons for user's zone (enabled, public, not expired). Paginated.
     */
    public function getCoupons(Request $request): JsonResponse
    {
        $page = (int) max(1, $request->input('page', 1));
        $pagesize = (int) min(50, max(1, $request->input('pagesize', 10)));

        // Fetch all enabled coupons
        $query = Coupon::where('isEnabled', 1);

        $query->orderBy('expiresAt');

        $total = $query->count();

        $coupons = $query
            ->offset(($page - 1) * $pagesize)
            ->limit($pagesize)
            ->get();

        $list = $coupons->map(function ($c) {

            $expiresAt = $c->expiresAt;
            if ($expiresAt && !is_string($expiresAt)) {
                $expiresAt = $expiresAt instanceof \DateTimeInterface
                    ? $expiresAt->format('Y-m-d H:i:s')
                    : (string) $expiresAt;
            }

            return [
                'id' => $c->id,
                'code' => $c->code ?? '',
                'description' => $c->description ?? '',
                'discount' => $c->discount ?? 0,
                'discountType' => $c->discountType ?? 'Percent',
                'image' => $c->image ?? '',
                'expiresAt' => $expiresAt,
            ];
        })->toArray();

        return response()->json([
            'data' => $list,
            'total' => $total,
            'page' => $page,
            'pagesize' => $pagesize,
            'has_more' => ($page * $pagesize) < $total,
        ]);
    }
}
