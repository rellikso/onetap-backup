<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->segment(1) != 'admin') {
            $locale = $request->segment(array_key_last($request->segments()) + 1);

            if (!in_array($locale, config('languages')) && $request->cookie('locale')) {
                $locale = $request->cookie('locale');
            }

            if (!in_array($locale, config('languages'))) {
                $locale = session()->get('locale');
            }

            if (!in_array($locale, config('languages'))) {
                $locale = config('app.locale');
            }

            if (!in_array($locale, config('languages'))) {
                $locale = config('app.fallback_locale');
            }

            $codeForRemove = 'UA';
            $codeToRemove = 'ru';

            $remoteAddr = $request->server('HTTP_CF_CONNECTING_IP') ?: $request->server('REMOTE_ADDR');
            $excludedIPs = explode(',', env('LOCAL_IPS'));

            if (in_array($remoteAddr, $excludedIPs)) {
                $remoteAddr = '94.124.162.25';
            }

            $addrData = Http::retry(3, 200)
                ->timeout(30)
                ->get(env('IP_API_URL') . $remoteAddr);

            if ($addrData->status() === 200) {
                $addrData = $addrData->json();

                if ($addrData['countryCode'] === $codeForRemove && $locale === $codeToRemove) {
                    $locale = config('app.locale');
                }
            }

            app()->setLocale($locale);

            session()->put('locale', $locale);

            $cookieLocale = cookie('locale', $locale, env('LOCALE_LIFETIME', 120));
            $cookieConsent = $request->cookie(config('cookie-consent.cookie_name'));

            $response = $next($request)
                ->withCookie($cookieLocale);

            if ($cookieConsent) {
                return $response
                    ->withCookie($cookieConsent);
            } else {
                return $response;
            }
        } else {
            return $next($request);
        }
    }
}
