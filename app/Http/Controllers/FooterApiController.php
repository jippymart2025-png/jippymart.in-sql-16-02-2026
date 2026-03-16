<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class FooterApiController extends Controller
{
    /**
     * Settings + vendor commission for pricing. Used by getPrice/getFormattedPrice.
     */
    public function getSettings(): JsonResponse
    {
        $adminCommission = \App\Models\Setting::getByDocument('AdminCommission') ?: [];
        return response()->json([
            'AdminCommission' => $adminCommission,
        ]);
    }

    /**
     * Vendor by id with adminCommission for price calculation.
     */
    public function getVendorCommission(string $vendorId): JsonResponse
    {
        $vendor = Vendor::find($vendorId);
        $adminCommission = \App\Models\Setting::getByDocument('AdminCommission') ?: [];
        $commission = $vendor && $vendor->adminCommission ? (is_array($vendor->adminCommission) ? $vendor->adminCommission : (array) $vendor->adminCommission) : $adminCommission;
        return response()->json([
            'adminCommission' => $commission,
        ]);
    }

    /**
     * Current user profile for header (name, picture, shippingAddress).
     */
    public function getUserProfile(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['profile' => null]);
        }
        $profile = [
            'firstName' => $user->name ? explode(' ', $user->name)[0] ?? $user->name : '',
            'lastName' => $user->name ? implode(' ', array_slice(explode(' ', $user->name), 1)) : '',
            'profilePictureURL' => $user->profile_picture ?? $user->profilePictureURL ?? '',
            'shippingAddress' => $user->shipping_address ?? $user->shippingAddress ?? null,
        ];
        return response()->json(['profile' => $profile]);
    }

    /**
     * Referral code for current user (to show "Your referral code: XXX").
     */
    public function getReferralCode(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['referralCode' => null]);
        }
        $userId = $user->id;
        $ref = Referral::where('referrer_user_id', $userId)->first();
        $code = $ref ? $ref->referral_code : (Schema::hasColumn((new User)->getTable(), 'referral_code') ? $user->referral_code : null);
        return response()->json(['referralCode' => $code]);
    }

    /**
     * Update current user shipping address.
     */
    public function updateShippingAddress(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }
        $table = (new User)->getTable();
        if (!Schema::hasColumn($table, 'shipping_address') && !Schema::hasColumn($table, 'shippingAddress')) {
            return response()->json(['success' => true]);
        }
        $col = Schema::hasColumn($table, 'shipping_address') ? 'shipping_address' : 'shippingAddress';
        $address = [
            'line1' => $request->input('line1'),
            'line2' => $request->input('line2'),
            'city' => $request->input('city'),
            'country' => $request->input('country'),
            'postalCode' => $request->input('postalCode'),
        ];
        $user->$col = $address;
        $user->save();
        return response()->json(['success' => true]);
    }
}
