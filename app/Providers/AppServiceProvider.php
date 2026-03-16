<?php

namespace App\Providers;

use App\Models\Currency;
use App\Models\DynamicNotification;
use App\Models\EmailTemplate;
use App\Models\Setting;
use App\Models\Zone;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if (env('FIREBASE_APIKEY')) {
            setcookie('XSRF-TOKEN-AK', bin2hex(env('FIREBASE_APIKEY')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-AD', bin2hex(env('FIREBASE_AUTH_DOMAIN')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-DU', bin2hex(env('FIREBASE_DATABASE_URL')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-PI', bin2hex(env('FIREBASE_PROJECT_ID')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-SB', bin2hex(env('FIREBASE_STORAGE_BUCKET')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-MS', bin2hex(env('FIREBASE_MESSAAGING_SENDER_ID')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-AI', bin2hex(env('FIREBASE_APP_ID')), time() + 3600, "/");
            setcookie('XSRF-TOKEN-MI', bin2hex(env('FIREBASE_MEASUREMENT_ID')), time() + 3600, "/");
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('layouts.footer', function ($view) {
            $footerData = [
                'DriverNearBy' => Setting::getByDocument('DriverNearBy') ?: [],
                'googleMapKey' => Setting::getByDocument('googleMapKey') ?: [],
                'footerTemplate' => Setting::getByDocument('footerTemplate') ?: [],
                'languages' => Setting::getByDocument('languages') ?: [],
                'restaurant' => Setting::getByDocument('restaurant') ?: [],
                'placeHolderImage' => Setting::getByDocument('placeHolderImage') ?: [],
                'DineinForRestaurant' => Setting::getByDocument('DineinForRestaurant') ?: [],
                'notification_setting' => Setting::getByDocument('notification_setting') ?: [],
                'AdminCommission' => Setting::getByDocument('AdminCommission') ?: [],
                'zones' => Zone::where('publish', 1)->get()->map(function ($z) {
                    return ['id' => $z->id, 'name' => $z->name, 'area' => $z->area];
                })->toArray(),
                'currency' => null,
                'dynamic_notification' => [],
            'emailTemplate' => [],
            ];
            $emailTpl = EmailTemplate::where('type', 'new_order_placed')->first();
            if ($emailTpl) {
                $footerData['emailTemplate'] = [
                    'subject' => $emailTpl->subject ?? '',
                    'message' => $emailTpl->message ?? '',
                ];
            }
            $currency = Currency::where('isActive', 1)->first();
            if ($currency) {
                $footerData['currency'] = [
                    'symbol' => $currency->symbol ?? '₹',
                    'symbolAtRight' => (bool) $currency->symbolAtRight,
                    'decimal_degits' => (int) ($currency->decimal_degits ?? 0),
                ];
            }
            $notifs = DynamicNotification::all();
            foreach ($notifs as $n) {
                $footerData['dynamic_notification'][$n->type] = [
                    'subject' => $n->subject ?? '',
                    'message' => $n->message ?? '',
                ];
            }
            $view->with('footerData', $footerData);
        });
    }
}
