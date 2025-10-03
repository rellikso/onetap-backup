<?php
namespace App\Traits;

use App\Models\Orders;
use App\Models\PartnershipRequests;
use App\Models\PaymentMethods;
use App\Models\Preorders;
use App\Models\SiteIndustries;
use App\Notifications\PartnershipRequest;
use App\Notifications\PreOrder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

trait LandingTrait {
    public function getIdBySlug(string $slug): int
    {
        preg_match_all('#(?<=-)\d+$#i', $slug, $id, PREG_PATTERN_ORDER);
        $id = (int)$id[0][0];

        return $id;
    }

    public function createPreorder(Request $request): JsonResponse
    {
        $messages = [];

        if ($request->has('tariff_id') && $request->tariff_id) {
            $messages['name.required'] = __('profile.settings.errors.name_required', ['url' => route('profile.settings')]);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:50', "regex:#^[a-z' -]+$|^[а-я' -]+$#iu", "not_regex:#^[ '-]#iu", "not_regex:#[ '-]$#iu", "not_regex:#[ '-]{2,}#iu"],
            'phone' => ['required', 'string:13', 'regex:/^\+\d{12}$/'],
            'tariff_id' => ['nullable', 'numeric', 'exists:tariffs,id'],
            'message' => ['required', 'string'],
        ], $messages);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $preOrder = Preorders::create([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'tariff_id' => $request->get('tariff_id'),
            'message' => $request->get('message'),
            'status' => 'pending',
        ]);

        Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
            ->notify(new PreOrder($preOrder));

        return response()->json([
            'status'=> 'success',
        ]);
    }

    public function createPartnershipRequest(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:50', "regex:#^[a-z' -]+$|^[а-я' -]+$#iu", "not_regex:#^[ '-]#iu", "not_regex:#[ '-]$#iu", "not_regex:#[ '-]{2,}#iu"],
            'phone' => ['required', 'string:13', 'regex:/^\+\d{12}$/'],
            'url' => ['nullable', 'url'],
            'message' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $partnershipRequest = PartnershipRequests::create([
            'name' => $request->get('name'),
            'phone' => $request->get('phone'),
            'url' => $request->get('url'),
            'message' => $request->get('message'),
            'status' => 'pending',
        ]);

        Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
            ->notify(new PartnershipRequest($partnershipRequest));

        return response()->json([
            'status'=> 'success',
        ]);
    }

    public function getInitialData(Request $request): array
    {
        $data = [];
        $data['locale'] = app()->getLocale();
        $data['format'] = 'd F Y';

        if ($data['locale'] == 'en') {
            $data['format'] = 'F d, Y';
        }

        $locKeys = config('languages');
        $locValues = [];

        foreach($locKeys as $locKey) {
            $locValues[] = strtoupper($locKey == 'uk' ? 'ua' : $locKey);
        }

        $data['detailsLocales'] = $data['locales'] = array_combine($locKeys, $locValues);

        $codeForRemove = 'UA';
        $codeToRemove = 'ru';

        $remoteAddr = $request->server('HTTP_CF_CONNECTING_IP') ?: $request->server('REMOTE_ADDR');
        $excludedIPs = explode(',', env('LOCAL_IPS'));

        if (in_array($remoteAddr, $excludedIPs)) {
            $remoteAddr = '94.124.162.25';
        }

        try {
            $addrData = Http::retry(3, 200)
                ->timeout(30)
                ->get(env('IP_API_URL') . $remoteAddr);

            if ($addrData->status() === 200) {
                $addrData = $addrData->json();

                if ($addrData['countryCode'] === $codeForRemove) {
                    unset($data['locales'][$codeToRemove]);
                }
            }
        } catch (ConnectionException $e) {
            unset($data['locales'][$codeToRemove]);
        }

        $currLocale = $data['locales'][$data['locale']];
        unset($data['locales'][$data['locale']]);
        $data['locales'] = array_merge([$data['locale'] => $currLocale], $data['locales']);

        $data['segments'] = $request->segments();
        $lastSegmentKey = array_key_last($data['segments']);

        foreach ($data['locales'] as $key => $lang) {
            if (!is_null($lastSegmentKey) && array_key_exists($lastSegmentKey, $data['segments']) && $data['segments'][$lastSegmentKey] == $key) {
                unset($data['segments'][$lastSegmentKey]);
            }
        }

        $url = implode('/', $data['segments']);
        $data['urlToSwitch'] = [];

        foreach($data['locales'] as $key => $lang) {
            if ($key != $data['locale']) {
                if ($url) {
                    $data['urlToSwitch'][$key] = '/' . $url;
                } else {
                    $data['urlToSwitch'][$key] = '';
                }

                $data['urlToSwitch'][$key] .= '/' . $key;
            }
        }

        $industries = SiteIndustries::with('translations')
            ->where(['enabled' => 1])
            ->orderBy('sort_order', 'asc')
            ->get(['id', 'name', 'site_cover_' . $data['locale'], 'mobile_cover_' . $data['locale'], 'demo_url']);

        $data['industries'] = $industries->map(function ($industry) use ($data) {
            $industry = $industry->translate($data['locale']);
            $industry = json_decode(json_encode($industry), true);

            $industry['site_cover_' . $data['locale']] = Storage::disk('public')
                ->url($industry['site_cover_' . $data['locale']]);

            $industry['mobile_cover_' . $data['locale']] = Storage::disk('public')
                ->url($industry['mobile_cover_' . $data['locale']]);

            return $industry;
        })
            ->toArray();

        $data['contactPhones'] = $data['contactEmails'] = [];

        if (setting('site.contact_phone')) {
            $data['contactPhones'] = preg_split('/\s*,\s*/iu', setting('site.contact_phone'), -1, PREG_SPLIT_NO_EMPTY);
        }

        if (setting('site.contact_email')) {
            $data['contactEmails'] = preg_split('/\s*,\s*/iu', setting('site.contact_email'), -1, PREG_SPLIT_NO_EMPTY);

            foreach ($data['contactEmails'] as $key => $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    unset($data['contactEmails'][$key]);
                }
            }
        }

        $data['appStoreURL'] = '#';

        if (setting('site.app_store_url')) {
            $data['appStoreURL'] = setting('site.app_store_url');
        }

        $data['user'] = $request->user();

        $data['hasTrial'] = true;

        if ($request->user() && !$request->user()->hasRole('admin')) {
            $paymentMethod = PaymentMethods::where([
                'name' => 'FREE',
            ])
                ->first();

            $data['hasTrial'] = Orders::join('user_sites as us', 'orders.site_id', '=', 'us.site_id')
                ->where([
                    'us.user_id' => $request->user()->id,
                    'orders.payment_method_id' => $paymentMethod->id,
                ])
                ->count();

            settype($data['hasTrial'], 'bool');

            $data['hasTrial'] = !$data['hasTrial'];
        }

        return $data;
    }
}
