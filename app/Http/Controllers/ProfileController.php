<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\AdditionalServices;
use App\Models\AdditionalServiceTypes;
use App\Models\Cards;
use App\Models\Currencies;
use App\Models\DataBridges;
use App\Models\Orders;
use App\Models\PaymentMethods;
use App\Models\ProfileFaq;
use App\Models\ReferralPayments;
use App\Models\Servers;
use App\Models\Services;
use App\Models\Sites;
use App\Models\Tariffs;
use App\Models\User;
use App\Models\VideoCategories;
use App\Models\Videos;
use App\Models\WithdrawalMethods;
use App\Models\Withdrawals;
use App\Notifications\NoFreeServersNotification;
use App\Notifications\WebhookNotification;
use App\Rules\cardValidity;
use App\Services\OrderService;
use App\Traits\LandingTrait;
use App\Traits\SiteProcessing;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use LandingTrait;
    use SiteProcessing;

    private $wayForPayPrefix = '';

    protected $sidebarLinks = [
        'projects',
        /*'payment',
        'promotion',*/
        'videos',
        'services',
        'support',
        'settings',
        'referral',
    ];

    public function __construct()
    {
        if (setting('site.wfp_test')) {
            $this->wayForPayPrefix = 'DEV_';
        }
    }

    protected function getWorkingDays($startDate, $endDate, $holidays = [])
    {
        // do strtotime calculations just once
        $endDate = strtotime($endDate);
        $startDate = strtotime($startDate);

        //The total number of days between the two dates. We compute the no. of seconds and divide it to 60*60*24
        //We add one to inlude both dates in the interval.
        $days = ($endDate - $startDate) / 86400 + 1;

        $no_full_weeks = floor($days / 7);
        $no_remaining_days = fmod($days, 7);

        //It will return 1 if it's Monday,.. ,7 for Sunday
        $the_first_day_of_week = date("N", $startDate);
        $the_last_day_of_week = date("N", $endDate);

        //---->The two can be equal in leap years when february has 29 days, the equal sign is added here
        //In the first case the whole interval is within a week, in the second case the interval falls in two weeks.
        if ($the_first_day_of_week <= $the_last_day_of_week) {
            if ($the_first_day_of_week <= 6 && 6 <= $the_last_day_of_week)
                $no_remaining_days--;
            if ($the_first_day_of_week <= 7 && 7 <= $the_last_day_of_week)
                $no_remaining_days--;
        } else {
            // (edit by Tokes to fix an edge case where the start day was a Sunday
            // and the end day was NOT a Saturday)

            // the day of the week for start is later than the day of the week for end
            if ($the_first_day_of_week == 7) {
                // if the start date is a Sunday, then we definitely subtract 1 day
                $no_remaining_days--;

                if ($the_last_day_of_week == 6) {
                    // if the end date is a Saturday, then we subtract another day
                    $no_remaining_days--;
                }
            } else {
                // the start date was a Saturday (or earlier), and the end date was (Mon..Fri)
                // so we skip an entire weekend and subtract 2 days
                $no_remaining_days -= 2;
            }
        }

        //The no. of business days is: (number of weeks between the two dates) * (5 working days) + the remainder
//---->february in none leap years gave a remainder of 0 but still calculated weekends between first and last day, this is one way to fix it
        $workingDays = $no_full_weeks * 5;
        if ($no_remaining_days > 0) {
            $workingDays += $no_remaining_days;
        }

        //We subtract the holidays
        foreach ($holidays as $holiday) {
            $time_stamp = strtotime($holiday);
            //If the holiday doesn't fall in weekend
            if ($startDate <= $time_stamp && $time_stamp <= $endDate && date("N", $time_stamp) != 6 && date("N", $time_stamp) != 7)
                $workingDays--;
        }

        return $workingDays;
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.settings.h1');

        return view('profile.edit', $data);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.settings')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function profileProjects(Request $request)
    {
        if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.projects.h1');

        $services = Services::where('enabled', 1)
            ->get(['id', 'id_name', 'name'])
            ->toArray();

        $data['projectsTotal'] = 0;

        foreach ($services as $service) {
            $sites = Sites::with([
                'services.translations',
                'user',
                'orders.tariff.translations',
                'orders.orderStatus.translations',
                'industry.translations'
            ])
                ->join('user_sites', 'sites.id', '=', 'user_sites.site_id')
                ->join('services', 'services.id', '=', 'sites.service_id')
                ->where([
                    'user_sites.user_id' => $request->user()->id,
                    'services.id' => $service['id'],
                ])
                ->paginate(
                    setting('site.projects_per_page'),
                    ['sites.*'],
                    $service['id_name'] . '_page'
                );

            $data['services'][$service['id_name']]['data'] = $sites->map(function ($site) use ($data, $service) {
                $industry = $site->industry->translate($data['locale']);
                $industry = json_decode(json_encode($industry), true);

                $services = $site->services->map(function ($service) use ($data) {
                    $service = $service->translate($data['locale']);
                    $service = json_decode(json_encode($service), true);

                    return $service;
                })
                    ->toArray();

                $site->setRelation('orders', $site->orders()->orderBy('created_at', 'desc')->limit(1)->get());

                $orders = $site->orders->map(function ($order) use ($data) {
                    $tariff = $order->tariff->translate($data['locale']);
                    $tariff = json_decode(json_encode($tariff), true);
                    $currency = $order->tariff->currency->translate($data['locale']);
                    $currency = json_decode(json_encode($currency), true);
                    $orderStatus = $order->orderStatus->translate($data['locale']);
                    $orderStatus = json_decode(json_encode($orderStatus), true);

                    return $order;
                })
                    ->toArray();

                $site = json_decode(json_encode($site), true);

                $site['order'] = $orders[0];

                if (strpos($service['id_name'], 'app') !== false && strpos($service['id_name'], 'webapp') === false) {
                    if (!empty($site['order'])) {
                        $workingDays = $this
                            ->getWorkingDays(
                                date('Y-m-d', strtotime($site['order']['created_at'])),
                                date('Y-m-d')
                            );
                        $workingDays = (int) round($workingDays);

                        if ($workingDays <= 7) {
                            $site['processing'] = true;
                        } else {
                            $site['processing'] = false;
                        }
                    } else {
                        $site['processing'] = false;
                    }
                }

                $site['industry'] = $industry;
                unset($site['industry_id'], $site['orders'], $site['order']['tariff']['translations'], $site['order']['tariff']['currency_id'], $site['order']['tariff']['currency']['translations'], $site['order']['order_status']['translations']);

                $site['services'] = $services;

                $site['industry']['site_cover_' . $data['locale']] = Storage::disk('public')
                    ->url($site['industry']['site_cover_' . $data['locale']]);

                $site['industry']['mobile_cover_' . $data['locale']] = Storage::disk('public')
                    ->url($site['industry']['mobile_cover_' . $data['locale']]);

                return $site;
            })
                ->toArray();

            $data['services'][$service['id_name']] = array_merge($data['services'][$service['id_name']], $service);

            $data['services'][$service['id_name']]['pagination'] = $sites
                ->onEachSide(2)
                ->withQueryString()
                ->links('pagination.profile');

            $data['projectsTotal'] += $sites->total();
        }

        return view('profile.projects', $data);
    }

    public function profileExtendProject(Request $request, OrderService $orderService, $id)
    {
        $data = $this->getInitialData($request);

        $data['title'] = __('profile.extend.h1');
        $data['sidebarLinks'] = $this->sidebarLinks;

        $site = Sites::with([
            'orders' => function ($query) {
                $query
                    ->select('site_id', 'tariff_id')
                    ->limit(1)
                    ->orderBy('created_at', 'desc');
            }
        ])
            ->join('user_sites', 'sites.id', '=', 'user_sites.site_id')
            ->where([
                'user_sites.user_id' => $request->user()->id,
                'sites.id' => $id,
            ])
            ->firstOrFail(['sites.id', 'service_id', 'industry_id', 'domain'])
            ->toArray();

        if (array_key_exists(0, $site['orders'])) {
            $site['tariff_id'] = $site['orders'][0]['tariff_id'];
            unset($site['orders']);
        }

        if (strpos($site['domain'], env('ROOT_DOMAIN')) !== false) {
            $site['freedomain'] = $site['domain'];
        } else {
            $site['customdomain'] = $site['domain'];
        }

        unset($site['domain']);

        $data['paymentMethods'] = PaymentMethods::where([
            'enabled' => 1,
        ])
            ->where('name', '!=', 'FREE')
            ->orderBy('sort_order', 'asc')
            ->get(['id', 'name', 'logo'])
            ->toArray();

        foreach ($data['paymentMethods'] as $key => $method) {
            $data['paymentMethods'][$key]['logo'] = Storage::disk('public')
                ->url($method['logo']);
        }

        $data['site'] = $site;
        unset($site['id']);

        $preOrderData = json_decode($orderService
            ->getOrderInfo($site)
            ->content(),
            true);

        $data = array_merge($data, $preOrderData);

        return view('profile.extend', $data);    }

    public function profileCreateProject(Request $request)
    {
        $servers = Servers::where(['enabled' => 1])
            ->where(function ($query) {
                $query->where([
                    'shared'=> 1
                ])
                    ->orWhereDoesntHave('sites');
            })
            ->count();
     if ($servers < 1)
     {
        return redirect()->route('profile.projects')->withErrors([
            'generalErrors' => [
                'no_free_servers' => __('To create a project, please contact support!'),
            ]
        ]);
     }
        /*if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }*/

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $errors = session()->get('errors', app(ViewErrorBag::class));

        if ($errors->has('generalErrors') && array_key_exists('no_free_servers', $errors->get('generalErrors'))) {
            $userData = [
                'phone' => request()->user()->phone,
                'name' => request()->user()->name,
            ];

            if (request()->old('tariff_id')) {
                $tariff = Tariffs::with('translations')
                    ->find(request()->old('tariff_id'));
                $tariff = json_decode(json_encode($tariff->translate($data['locale'])), true);

                $userData['tariff'] = $tariff['name'];
            }

            Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
                ->notify(new NoFreeServersNotification($userData));
        }

        if ($request->method() == 'POST') {
            $request->mergeIfMissing(['trial' => $data['hasTrial']]);
            $request->validate([
                '_token' => 'required',
                'tariff_id' => 'required_without:trial|numeric|exists:tariffs,id',
            ], $request->all());

            $data['tariff_id'] = $request->tariff_id;

            if ($request->has('tariff_id') && $request->tariff_id) {
                $tariffServiceId = Tariffs::find($data['tariff_id']);
                $data['tariff_service_id'] = $tariffServiceId->service_id;
            }
        }

        $data['processTrial'] = $data['hasTrial'];

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.create.h1');

        $tariffs = Tariffs::with([
            'translations' => [],
            'currency' => function ($query) {
                $query
                    ->with('translations')
                    ->select('id', 'symbol_left', 'symbol_right');
            }
        ])
            ->where(['enabled' => 1])
            ->orderBy('sort_order', 'asc')
            ->get();

        $data['tariffs'] = $tariffs->map(function ($tariff) use ($data) {
            $currency = $tariff->currency->translate($data['locale']);
            $currency = json_decode(json_encode($currency), true);
            $tariff = $tariff->translate($data['locale']);
            $tariff = json_decode(json_encode($tariff), true);
            $tariff['currency'] = $currency;
            unset($tariff['currency_id']);

            foreach ($data['detailsLocales'] as $key => $lang) {
                $tariff['details_' . $key] = json_decode($tariff['details_' . $key], true);

                if (is_array($tariff['details_' . $key]) && array_key_exists(0, $tariff['details_' . $key]) && array_key_exists('download_link', $tariff['details_' . $key][0])) {
                    $tariff['details_' . $key] = $tariff['details_' . $key][0];
                    $tariff['details_' . $key]['download_link'] = Storage::disk('public')
                        ->url($tariff['details_' . $key]['download_link']);
                }
            }

            return $tariff;
        })
            ->toArray();

        $services = Services::with('translations')
            ->where(['enabled' => 1])
            ->orderBy('sort_order', 'asc')
            ->get();

        $data['services'] = $services->map(function ($service) use ($data) {
            $service = $service->translate($data['locale']);
            $service = json_decode(json_encode($service), true);
            $service['slug'] = Str::slug($service['name']);

            return $service;
        })
            ->toArray();

        $additionalServices = AdditionalServices::with([
            'translations' => [],
            'currency' => function ($query) {
                $query
                    ->with('translations')
                    ->select('id', 'symbol_left', 'symbol_right');
            }
        ])
            ->where(['enabled' => 1])
            ->orderBy('sort_order', 'asc')
            ->get(['id', 'name', 'price_month', 'price_year', 'price_add_to_site', 'currency_id']);

        $data['additionalServices'] = $additionalServices->map(function ($additionalService) use ($data) {
            $currency = $additionalService->currency->translate($data['locale']);
            $currency = json_decode(json_encode($currency), true);
            $additionalService = $additionalService->translate($data['locale']);
            $additionalService = json_decode(json_encode($additionalService), true);
            $additionalService['currency'] = $currency;
            unset($additionalService['currency_id']);

            return $additionalService;
        })
            ->toArray();

        $data['paymentMethods'] = PaymentMethods::where(['enabled' => 1]);

        if ($data['processTrial'] === false) {
            $data['paymentMethods'] = $data['paymentMethods']
                ->where('name', '!=', 'FREE');
        }

        $data['paymentMethods'] = $data['paymentMethods']
            ->orderBy('sort_order', 'asc')
            ->get(['id', 'name', 'logo'])
            ->toArray();

        foreach ($data['paymentMethods'] as $key => $method) {
            $data['paymentMethods'][$key]['logo'] = Storage::disk('public')
                ->url($method['logo']);
        }

        $data['cards'] = Cards::where([
            'user_id' => $request->user()->id,
        ])
            ->get()
            ->toArray();

        $data['user'] = $request
            ->user()
            ->toArray();

        $waterIndustry = array_filter($data['industries'], function ($item) {
            return strpos($item['demo_url'], 'water') !== false;
        });

        if (is_array($waterIndustry) && count($waterIndustry) > 0) {}
        $waterIndustry = $waterIndustry[array_key_first($waterIndustry)];

        $data['waterIndustryId'] = $waterIndustry['id'] ?? null;

        return view('profile.create', $data);
    }

    public function profilePayments(Request $request)
    {
        /*
        if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }
        */

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.payments.h1');
        $data['cards'] = Cards::where([
            'user_id' => $request->user()->id,
        ])
            ->get()
            ->toArray();

        $data['user_id'] = $request->user()->id;

        $orders = Orders::with([
            'tariff' => function ($query) {
                $query->with([
                    'translations' => [],
                    'currency' => function ($query2) {
                        $query2
                            ->with('translations')
                            ->select('id', 'symbol_left', 'symbol_right');
                    }
                ]);
            },
        ])
            ->join('user_sites', 'user_sites.site_id', '=', 'orders.site_id')
            ->where([
                'user_sites.user_id' => $request->user()->id,
            ])
            ->select('orders.*')
            ->orderByDesc('orders.created_at')
            ->paginate(setting('site.projects_per_page'));

        $data['ordersPagination'] = $orders
            ->onEachSide(2)
            ->withQueryString()
            ->links('pagination.profile');

        $data['orders'] = $orders->map(function ($order) use ($data) {
            $tariff = $order->tariff->translate($data['locale']);
            $tariff = json_decode(json_encode($tariff), true);
            $currency = $order->tariff->currency->translate($data['locale']);
            $currency = json_decode(json_encode($currency), true);

            return $order;
        })
            ->toArray();

        return view('profile.payment', $data);
    }

    public function profilePromotions(Request $request)
    {
        if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.projects.h1');

        return view('profile.promotion', $data);
    }

    public function profileServices(Request $request)
    {
        if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }

        $this->clearProcessData($request);
        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.services.h1');

        $serviceTypes = AdditionalServiceTypes::with([
            'additionalServices' => function ($query) {
                $query->with([
                    'currency.translations',
                    'translations'
                ])
                    ->where([
                        'enabled' => 1,
                    ])
                    ->orderBy('sort_order', 'asc');
            },
            'translations'
        ])
            ->where([
                'enabled' => 1,
            ])
            ->orderBy('sort_order', 'asc')
            ->get();

        $data['serviceTypes'] = $serviceTypes->map(function ($serviceType) use ($data) {
            $serviceType = $serviceType->translate($data['locale']);

            $additionalServices = $serviceType->additionalServices->map(function ($additionalService) use ($data) {
                $currency = $additionalService->currency->translate($data['locale']);
                $currency = json_decode(json_encode($currency), true);
                $additionalService = $additionalService->translate($data['locale']);
                $additionalService = json_decode(json_encode($additionalService), true);
                $additionalService['currency'] = $currency;
                unset($additionalService['currency_id']);

                return $additionalService;
            })
                ->toArray();

            $serviceType = json_decode(json_encode($serviceType), true);
            $serviceType['additionalServices'] = $additionalServices;

            return $serviceType;
        })
            ->toArray();


        return view('profile.services', $data);
    }

    public function profileSupport(Request $request)
    {
        if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.support.h1');
        $data['fbMessengerUrl'] = setting('site.facebook');

        if (strpos($data['fbMessengerUrl'], 'http://m.me/') === false) {
            $data['fbMessengerUrl'] = 'http://m.me/' . $data['fbMessengerUrl'];
        }

        $data['imessage'] = setting('site.imessage');

        if (strpos($data['imessage'], 'imessage://') === false) {
            $data['imessage'] = 'imessage://' . $data['imessage'];
        }

        $profileFaq = ProfileFaq::with('translations')
            ->where(['enabled' => 1])
            ->orderBy('sort_order', 'asc')
            ->get(['id', 'question', 'answer']);

        $data['profileFaq'] = $profileFaq->map(function ($question) use ($data) {
            $question = $question->translate($data['locale']);
            $question = json_decode(json_encode($question), true);

            return $question;
        })
            ->toArray();

        return view('profile.support', $data);
    }

    public function profileThankYou(Request $request, $userId = null, $uniqId = null): View
    {
        if (!$userId || !$uniqId) {
            abort(404);
        }

        $initialData = Session::get('initialData');

        $bridge = DataBridges::where([
            'user_id' => $userId,
            'uniqid' => $userId . '_' . $uniqId,
        ])
            ->first();

        if (!is_array($initialData) || empty($initialData)) {
            if (!$bridge) {
                abort(404);
            }

            $initialData = json_decode($bridge->bridge_data, true);

            if (!Auth::check()) {
                $user = User::find($bridge->user_id);
                Auth::login($user);
            }
        }

        $request->merge($initialData);

        $data = $this->getInitialData($request);

        $tariff = Tariffs::with('translations')
            ->find($request->tariff_id);

        $site = Sites::with('server')
            ->where([
                'domain' => $request->domain
            ])
            ->first('server_id');

        $webhookData = [
            'domain' => $request->domain,
            'server_ip' => $site->server->ip,
            'root_password' => $site->server->root_password,
            'project_path' => '/www/wwwroot/' . $request->domain,
            'git_branch' => Str::replace('.', '_', $request->domain),
            'tariff' => $tariff->getTranslatedAttribute('name','en'),
        ];

        foreach (explode("\n", $tariff->webhook_url) as $url) {
            if (filter_var($url, FILTER_VALIDATE_URL) !== false) {
                $notificationBody = null;

                try {
                    $response = Http::withOptions([
                        'verify' => false,
                        'timeout' => 180
                    ])
                        ->retry(3, 200)
                        ->post($url, $webhookData);

                    $notificationBody = $response->body();
                } catch (RequestException $e) {
                    $response = $e->response;

                    $notificationBody = $response?->body();
                }

                Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
                    ->notify(new WebhookNotification($url, $notificationBody));
            }
        }

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.thankyou.h1');
        $data['clientPassword'] = __('profile.thankyou.unknown');
        $data['fbMessengerUrl'] = setting('site.facebook');

        if (strpos($data['fbMessengerUrl'], 'http://m.me/') === false) {
            $data['fbMessengerUrl'] = 'http://m.me/' . $data['fbMessengerUrl'];
        }

        $data['imessage'] = setting('site.imessage');

        if (strpos($data['imessage'], 'imessage://') === false) {
            $data['imessage'] = 'imessage://' . $data['imessage'];
        }

        $fakeData = false;

        if ($request->has('order_id')) {
             $order = Orders::with(['site', 'service.translations', 'tariff.translations'])
                ->find($request->order_id);

            if ($order) {
                $service = $order->service->translate($data['locale']);
                $service = json_decode(json_encode($service), true);
                $tariff = $order->tariff->translate($data['locale']);
                $tariff = json_decode(json_encode($tariff), true);
                $order = $order->toArray();

                $data['url'] = 'https://' . $order['site']['domain'] . '/admin';
                $data['showMobileHeader'] = (strpos($order['service']['id_name'], 'app') !== false) ? true : false;
                $data['thankyouHeader'] = $order['tariff']['thankyou_header'] ?: __('profile.thankyou.h1');
                $data['thankyouMobileHeader'] = $order['tariff']['thankyou_mobile_header'] ?: __('profile.thankyou.mobile_app_wait');
                $data['thankyouSiteAccess'] = $order['tariff']['thankyou_site_access'] ? preg_replace('/^[^<]+(?= <)/i', $order['tariff']['thankyou_site_access'], __('profile.thankyou.site_access', ['url' => $data['url']])) : __('profile.thankyou.site_access', ['url' => $data['url']]);

                if ($request->has('client_password')) {
                    $data['clientPassword'] = $request->client_password;
                }
            } else {
                $fakeData = true;
            }
        } else {
            $fakeData = true;
        }

        if ($fakeData) {
            $data['url'] = '#';
            $data['showMobileHeader'] = false;
        }

        return view('profile.thankyou', $data);
    }

    public function profileThankYouFromAPI(Request $request): RedirectResponse
    {
        $orderId = (int)$request->orderReference;
        $order = Orders::with(['paymentMethod', 'orderStatus'])
            ->find($orderId);

        if ($order->paymentMethod->name == 'VISA' && $order->orderStatus->status == 'success') {
            $this->processSite($request);
            /*} elseif ($order->paymentMethod->name == 'IBAN') {
                $this->setRecurringPayments($request->orderReference);*/
        }

        $initialData = $request->session()->get('initialData');

        $bridgeCriteria = explode('_', ($request->uniqid));

        $redirectParams = [
            'userId' => $bridgeCriteria[0],
            'uniqId' => $bridgeCriteria[1],
        ];

        $bridgeCriteria[1] = $request->uniqid;

        $bridge = DataBridges::where([
            'user_id' => $bridgeCriteria[0],
            'uniqid' => $bridgeCriteria[1],
        ])
            ->first();

        if (!is_array($initialData) || empty($initialData)) {
            $initialData = json_decode($bridge->bridge_data, true);

            if (!Auth::check()) {
                $user = User::find($bridge->user_id);
                Auth::login($user);
            }
        }

        $request->merge($initialData);

        return redirect()
            ->route('thankyou', $redirectParams);
    }

    public function profileReferral(Request $request)
    {
        /*
        if (!$request->user()->name || !$request->user()->email || !$request->user()->phone) {
            return \redirect()->route('profile.settings');
        }
        */

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.referral.h1');
        $data['fbMessengerUrl'] = setting('site.facebook');

        if (strpos($data['fbMessengerUrl'], 'http://m.me/') === false) {
            $data['fbMessengerUrl'] = 'http://m.me/' . $data['fbMessengerUrl'];
        }

        $data['imessage'] = setting('site.imessage');

        if (strpos($data['imessage'], 'imessage://') === false) {
            $data['imessage'] = 'imessage://' . $data['imessage'];
        }

        $defaultCurrency = Currencies::where('id', setting('site.currency_id'))->first(['symbol_left', 'symbol_right'])->translate($data['locale']);
        $defaultCurrency = json_decode(json_encode($defaultCurrency));

        $incomes = ReferralPayments::with([
            'tariff' => function ($query) {
                $query->with([
                    'currency' => function ($query2) {
                        $query2->select(['id', 'course']);
                    }
                ])
                    ->select(['id', 'currency_id']);
            }
        ])
            ->where('user_id', $request->user()->id)
            ->get(['amount', 'tariff_id'])
            ->map(function ($item) {
                return $item->amount / $item->tariff->currency->course;
            })
            ->toArray();

        $incomes = array_sum($incomes);

        $data['incomes'] = $defaultCurrency->symbol_left . round($incomes, 2) . $defaultCurrency->symbol_right;

        $withdrawals = Withdrawals::with([
            'currency' => function ($query) {
                $query->select(['id', 'course']);
            }
        ])
            ->get(['amount', 'currency_id'])
            ->map(function ($item) {
                return $item->amount / $item->currency->course;
            })
            ->toArray();

        $withdrawals = array_sum($withdrawals);

        $data['withdrawals'] = $defaultCurrency->symbol_left . round($withdrawals, 2) . $defaultCurrency->symbol_right;
        $data['minBalance'] = round(($incomes - $withdrawals), 2);
        $data['balance'] = $defaultCurrency->symbol_left . round(($incomes - $withdrawals), 2) . $defaultCurrency->symbol_right;

        $dateTime = Carbon::parse('-1 year')->translatedFormat('Y-m-d H:i:s');
        $data['activeUsersCount'] = ReferralPayments::where([
            ['u.id', '=', $request->user()->id],
            ['u.created_at', '>=', $dateTime],
            ['referral_payments.created_at', '>=', $dateTime],
        ])
            ->join('users as u', 'u.id', '=', 'referral_payments.user_id')
            ->distinct()
            ->count('referral_payments.referral_id');

        $data['minWithdrawalAmount'] = $defaultCurrency->symbol_left . setting('site.min_withdrawal_amount') . $defaultCurrency->symbol_right;
        $data['aboutList'] = explode("\n", __('profile.referral.about.list', [
            'percent' => setting('site.referral_percent'),
            'minWithdrawalAmount' => $data['minWithdrawalAmount']
        ]));
        $data['promotionsBannersDescription'] = explode("\n", __('profile.referral.promotions.banners_description'));
        $data['selectedTariffId'] = $data['selectedPromoId'] = null;

        $data['tariffs'] = Tariffs::with([
            'translations',
            'promos' => function ($query) use ($data) {
                $query
                    ->with('translations')
                    ->select(['id', 'tariff_id', 'name', 'width', 'height', 'preview_' . $data['locale'], 'download_' . $data['locale']])
                    ->orderBy('sort_order');
            }
        ])
            ->whereHas('promos', function ($query) use ($data) {
                $query
                    ->where(['enabled' => 1]);
            })
            ->where([
                'us.user_id' => $request->user()->id,
                'enabled' => 1
            ])
            ->join('orders as o', 'o.tariff_id', '=', 'tariffs.id')
            ->join('user_sites as us', 'us.site_id', '=', 'o.site_id')
            ->orderBy('sort_order')
            ->distinct()
            ->get(['tariffs.id', 'name', 'promoted'])
            ->map(function ($tariff) use ($data) {
                if (!$data['selectedTariffId']) {
                    $data['selectedTariffId'] = $tariff->id;
                }

                $tariff->setRelation('promos',
                    $tariff
                        ->promos()
                        ->where(['enabled' => 1])
                        ->orderBy('sort_order')
                        ->get()
                );

                $promos = $tariff->promos->map(function ($promo) use ($data) {
                    if (!$data['selectedPromoId']) {
                        $data['selectedPromoId'] = $promo->id;
                    }

                    $property = 'preview_' . $data['locale'];
                    $promo->$property = Storage::disk('public')->url($promo->$property);
                    $property = 'download_' . $data['locale'];
                    $promo->$property = json_decode($promo->$property);

                    if ($promo->$property && is_array($promo->$property) && !empty($promo->$property)) {
                        $promo->$property = $promo->$property[array_key_first($promo->$property)];

                        if (property_exists($promo->$property, 'download_link')) {
                            $promo->$property = Storage::disk('public')->url($promo->$property->download_link);
                        }
                    }

                    $promo = $promo->translate($data['locale']);
                    $promo = json_decode(json_encode($promo), true);
                    unset($promo['tariff_id']);

                    return $promo;
                })
                    ->toArray();

                $tariff = $tariff->translate($data['locale']);

                $tariff = json_decode(json_encode($tariff), true);

                unset($tariff['description'], $tariff['thankyou_header'], $tariff['thankyou_mobile_header'], $tariff['thankyou_site_access']);
                $tariff['promos'] = $promos;

                return $tariff;
            })
            ->toArray();

        $referralPayments = ReferralPayments::with([
            'referral' => function ($query) use ($data) {
                $query->select('id', 'phone');
            },
            'tariff' => function ($query) use ($data) {
                $query->with([
                    'translations',
                    'currency' => function ($query2) use ($data) {
                        $query2
                            ->with('translations')
                            ->select(['id', 'symbol_left', 'symbol_right', 'course']);
                    },
                ])
                    ->select('id', 'name', 'currency_id');
            }
        ])
            ->paginate(5, ['id', 'referral_id', 'tariff_id', 'created_at', 'status', 'amount']);

        $data['pagination'] = $referralPayments
            ->onEachSide(2)
            ->links('pagination.profile');

        $data['referralPayments'] = $referralPayments
            ->getCollection()
            ->transform(function ($referralPayment) use ($data, $defaultCurrency) {
                $tariff = $referralPayment->tariff->translate($data['locale']);
                $tariff = json_decode(json_encode($tariff));

                $referralPaymentData = [
                    'created_at' => $referralPayment->created_at->translatedFormat('d.m.Y'),
                    'friend' => Str::mask($referralPayment->referral->phone, '*', 4, 7),
                    'tariff' => $tariff->name,
                    'status' => $referralPayment->status,
                    'amount' => $defaultCurrency->symbol_left . round($referralPayment->amount / $referralPayment->tariff->currency->course, 2) . $defaultCurrency->symbol_right,
                ];

                return $referralPaymentData;
            })
            ->toArray();

        $data['withdrawalMethods'] = WithdrawalMethods::orderBy('sort_order')
            ->get(['id', 'logo', 'name'])
            ->map(function ($method) {
                $method->logo = Storage::disk('public')->url($method->logo);
                return $method;
            })
            ->toArray();

        return view('profile.referral', $data);
    }

    /**
     * Display the videos view.
     */
    public function profileVideos(Request $request)
    {
        $request->validate([
            'category_id' => 'sometimes|nullable|exists:video_categories,id',
            'title' => 'sometimes|nullable|string|max:255',
        ]);

        if ($request->has('category_id') && !$request->category_id && $request->has('title') && !$request->title) {
            return redirect()
                ->route('profile.videos', [], 301);
        }

        $this->clearProcessData($request);

        $data = $this->getInitialData($request);

        $data['sidebarLinks'] = $this->sidebarLinks;
        $data['title'] = __('profile.videos.h1');

        $categories = VideoCategories::with('translations')
            ->where([
                'enabled' => 1,
            ])
            ->orderBy('sort_order', 'asc')
            ->get();

        $data['categories'] = $categories->map(function ($videoCategory) use ($data) {
            $videoCategory = $videoCategory->translate($data['locale']);
            $videoCategory = json_decode(json_encode($videoCategory), true);

            return $videoCategory;
        })
            ->toArray();

        $selectedId = $request->get('category_id') ?? old('category_id');
        $selectedName = __("profile.videos.category");

        if ($selectedId) {
            $cat = collect($categories)->firstWhere('id', $selectedId);

            if ($cat) {
                $selectedName = $cat->getTranslatedAttribute('name', $data['locale']);
            }
        }

        $data['selectedName'] = $selectedName;

        $videos = Videos::query()
            ->with('translations')
            ->where('enabled', 1);

        if ($selectedId) {
            $videos = $videos
                ->join('category_videos as cv', 'videos.id', '=', 'cv.video_id')
                ->where('cv.category_id', $selectedId);
        }

        if ($request->has('title') && $request->title) {
            $videos = $videos
                ->leftJoin('translations as t', function($join) use ($data) {
                    $join->on('videos.id', '=', 't.foreign_key')
                        ->where('t.table_name', '=', 'videos')
                        ->where('t.column_name', '=', 'title')
                        ->where('t.locale', '=', $data['locale']);
                })
                ->where(function($query) use ($request) {
                    $query->where('videos.title', 'like', $request->title . '%')
                        ->orWhere('t.value', 'like', $request->title . '%');
                });
        }

        $videos = $videos
            ->orderByDesc('videos.created_at')
            ->paginate(6, ['videos.*']);

        $data['videos'] = $videos->map(function ($video) use ($data) {
            $formattedCreatedAt = $video->created_at->translatedFormat($data['format']);

            $video = $video->translate($data['locale']);
            $video = json_decode(json_encode($video), true);

            if ($video['youtube_url']) {
                $video['src'] = $video['youtube_url'];
            } else {
                $video['src'] = Storage::disk('public')
                    ->url($video['src']);
            }
            unset($video['youtube_url']);

            if ($video['preview']) {
                $video['preview'] = Storage::disk('public')
                    ->url($video['preview']);
            } else {
                unset($video['preview']);
            }

            $video['created_at'] = $formattedCreatedAt;

            return $video;
        })
            ->toArray();

        $data['pagination'] = $videos
            ->onEachSide(2)
            ->withQueryString()
            ->links('pagination.profile');

        return view('profile.videos', $data);
    }

    public function addCard(Request $request): RedirectResponse
    {
        $request->validate([
            '_token' => 'required',
            'card_number' => [
                'required',
                'regex:#^\d{4}( \d{4}){3}$#'
            ],
            'card_validity' => [
                'required',
                'regex:#^((0[1-9])|(1[0-2]))/\d{2}$#',
                new cardValidity(),
            ],
            'cvv' => 'required|digits:3',
            'main' => 'required|boolean',
        ]);

        $data = $request->except(['_token']);
        $data['card_number'] = preg_replace('#\D#', '', $data['card_number']);
        $data['card_validity'] = explode('/', $data['card_validity']);
        $data['exp_month'] = $data['card_validity'][0];
        $data['exp_year'] = $data['card_validity'][1];

        unset($data['card_validity']);

        $data['user_id'] = $request->user()->id;

        $card = Cards::firstOrNew($data);
        $card->save();

        return redirect()
            ->back();
    }

    public function setCardMain(Request $request): RedirectResponse
    {
        $request->validate([
            '_token' => 'required',
            'id' => 'required|integer',
            'main' => 'required|boolean',
        ]);

        $card = Cards::where([
            'id' => $request->id,
            'user_id' => $request->user()->id,
        ])
            ->firstOrFail();

        Cards::where([
            'user_id' => $request->user()->id,
        ])
            ->update([
                'main' => 0
            ]);

        $card = Cards::where([
            'id' => $request->id,
            'user_id' => $request->user()->id,
        ])
            ->first();

        $card->main = 1;
        $card->save();

        return redirect()
            ->back();
    }

    public function deleteCard(Request $request): RedirectResponse
    {
        $request->validate([
            '_token' => 'required',
            'id' => 'required|integer',
        ]);

        Cards::where([
            'id' => $request->id,
            'user_id' => $request->user()->id,
        ])
            ->delete();

        return redirect()
            ->back();
    }

    public function processTariff(Request $request, int $tariffId): View
    {
        $data = $this->getInitialData($request);
        $data['tariffId'] = $tariffId;

        return view('profile.process-tariff', $data);
    }
}
