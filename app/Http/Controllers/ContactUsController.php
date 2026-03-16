<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactUsController extends Controller
{
    public function __construct()
    {
        if (!isset($_COOKIE['address_name'])) {
            \Redirect::to('set-location')->send();
        }
    }

    /**
     * Contact us page: data from MySQL (currency, placeholder, logged-in user).
     */
    public function index()
    {
        $placeHolder = Setting::getByDocument('placeHolderImage') ?: [];
        $placeholderImage = $placeHolder['image'] ?? asset('img/placeholder.png');
        $currency = Currency::where('isActive', 1)->first();
        $contactData = [
            'currentCurrency' => $currency ? $currency->symbol : '',
            'currencyAtRight' => $currency ? (bool) $currency->symbolAtRight : false,
            'placeholderImage' => $placeholderImage,
            'user' => null,
        ];
        if (Auth::check()) {
            $u = Auth::user();
            $name = $u->name ?? '';
            $parts = explode(' ', trim($name), 2);
            $contactData['user'] = [
                'firstName' => $parts[0] ?? '',
                'lastName' => $parts[1] ?? '',
                'email' => $u->email ?? '',
                'phoneNumber' => $u->phone ?? $u->phoneNumber ?? '',
                'profilePictureURL' => $u->profilePictureURL ?? $u->profile_picture_url ?? '',
            ];
        }
        return view('contact_us.contact_us', ['contactData' => $contactData]);
    }
}
