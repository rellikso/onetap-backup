<?php

namespace App\Http\Controllers;

use App\Models\AdditionalServices;
use App\Models\Cards;
use App\Models\DataBridges;
use App\Models\Orders;
use App\Models\OrderServices;
use App\Models\OrderStatuses;
use App\Models\PaymentMethods;
use App\Models\ReferralPayments;
use App\Models\Servers;
use App\Models\Services;
use App\Models\SiteIndustries;
use App\Models\Sites;
use App\Models\Tariffs;
use App\Traits\SiteProcessing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    use SiteProcessing;

    private $wayForPayPrefix = '';

    public function __construct()
    {
        if (setting('site.wfp_test')) {
            $this->wayForPayPrefix = 'DEV_';
        }
    }

    public function processPayment(Request $request)
    {
        if ($request->freedomain) {
            if (strpos($request->freedomain, env('ROOT_DOMAIN')) === false) {
                $domain = $request->freedomain . '.' . env('ROOT_DOMAIN');
            } else {
                $domain = $request->freedomain;
            }
        } elseif ($request->customdomain) {
            $domain = $request->customdomain;
        }

        $site = Sites::where(
            [
                'domain' => $domain
            ]
        )
            ->first('id');

        $tariff = Tariffs::with('currency')
            ->find($request->tariff_id);

        $siteIsNew = !$site;
        $siteIsFree = false;

        if ($siteIsNew) {
            $query = Servers::where([
                'enabled' => 1,
                'shared' => $tariff->shared,
            ]);

            $server = null;

            if ($tariff->shared) {
                $servers = $query->get();

                foreach ($servers as $candidate) {
                    $response = Http::withOptions([
                        'verify' => false,
                        'timeout' => 180
                    ])
                        ->retry(3, 200)
                        ->post($candidate->node_url . '/api/getdiskspace');

                    if ($response->ok()) {
                        $result = json_decode($response->body(), true);

                        if (
                            $result &&
                            is_array($result) &&
                            array_key_exists(0, $result) &&
                            array_key_exists('size', $result[0]) &&
                            Str::endsWith(last($result[0]['size']), '%')
                        ) {
                            if ((int)last($result[0]['size']) < 80) {
                                $server = $candidate;
                                break;
                            } else {
                                $candidate->update([
                                    'enabled' => 0
                                ]);
                            }
                        }
                    }
                }
            } else {
                $server = $query
                    ->whereDoesntHave('sites')
                    ->first();
            }

            $domainCheck = $this
                ->domainCheck($domain)
                ->getData(true);

            if ($domainCheck['available'] === false) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'generalErrors' => [
                            'domain_is_busy' => __('Seems this domain is already busy, please select some another one!'),
                        ]
                    ]);
            }
        } else {
            $server = Servers::where(['site_id' => $site->id]);
        }

        if ($server) {
            $request->validate([
                '_token' => 'required',
                'tariff_id' => 'required|numeric|exists:tariffs,id',
                'service_id' => 'required|numeric|exists:services,id',
                'industry_id' => 'required|numeric|exists:site_industries,id',
                'freedomain' => [
                    'required_without:customdomain',
                    'unique:sites,domain' . (!$siteIsNew ? ',' . $site->id : '')
                ],
                'customdomain' => [
                    'required_without:freedomain',
                    'unique:sites,domain' . (!$siteIsNew ? ',' . $site->id : '')
                ],
                'services' => 'array|nullable',
                'services.*' => 'required|numeric|exists:services,id',
                'payment_method' => 'required|string|exists:payment_methods,name',
                /*
                'card_id' => [
                    function (string $attribute, mixed $value, Closure $fail) use ($request) {
                        if (urldecode($request->payment_method) === 'VISA') {
                            if (!$request->has('card_id') && !$request->card_number && !$request->card_validity && !$request->cvv) {
                                $fail('validation.required_without')->translate([
                                    'attribute' => 'card_id',
                                    'values' => $attribute,
                                ]);
                            }

                            if (intval($value) != $value) {
                                $fail('validation.integer')->translate(['attribute' => $attribute]);
                            }

                            if (!Cards::find($value)) {
                                $fail('validation.exists')->translate(['attribute' => $attribute]);
                            }
                        }
                    },
                ],
                'card_number' => [
                    function (string $attribute, mixed $value, Closure $fail) use ($request) {
                        if (urldecode($request->payment_method) === 'VISA') {
                            if (!$request->has('card_id') && !$value) {
                                $fail('validation.required_without')->translate([
                                    'attribute' => $attribute,
                                    'values' => 'card_id',
                                ]);
                            }

                            if (!$request->has('card_id') && $value && !preg_match('#^\d{4}([ \+]\d{4}){3}$#', $value)) {
                                $fail('validation.regex')->translate(['attribute' => $attribute]);
                            }
                        }
                    },
                ],
                'card_validity' => [
                    function (string $attribute, mixed $value, Closure $fail) use ($request) {
                        if (urldecode($request->payment_method) === 'VISA') {
                            if (!$request->has('card_id') && !$value) {
                                $fail('validation.required_without')->translate([
                                    'attribute' => $attribute,
                                    'values' => 'card_id',
                                ]);
                            }

                            if (!$request->has('card_id') && $value && !preg_match('#^((0[1-9])|(1[0-2]))/\d{2}$#', $value)) {
                                $fail('validation.regex')->translate(['attribute' => $attribute]);
                            }

                            if (!$request->has('card_id') && $value && preg_match('#^((0[1-9])|(1[0-2]))/\d{2}$#', $value)) {
                                $workValue = explode('/', $value);

                                $currCent = intval(floor(date('Y') / 100) * 100);
                                $nextCent = $currCent + 100;

                                if (intval($workValue[1]) < intval(date('y'))) {
                                    $workValue[1] += $nextCent;
                                } else {
                                    $workValue[1] += $currCent;
                                }

                                $workValue = implode('/', $workValue);

                                $expires = DateTime::createFromFormat('m/Y', $workValue);
                                $now = new DateTime();

                                if ($expires < $now) {
                                    $fail('validation.card_validity')->translate();
                                }
                            }
                        }
                    },
                ],
                'cvv' => [
                    function (string $attribute, mixed $value, Closure $fail) use ($request) {
                        if (urldecode($request->payment_method) === 'VISA') {
                            if (!$request->has('card_id') && !$value) {
                                $fail('validation.required_without')->translate([
                                    'attribute' => $attribute,
                                    'values' => 'card_id',
                                ]);
                            }

                            if (!$request->has('card_id') && $value && !preg_match('#^\d{3}$#', $value)) {
                                $fail('validation.regex')->translate(['attribute' => $attribute]);
                            }
                        }
                    },
                ],
                'main' => [
                    function (string $attribute, mixed $value, Closure $fail) use ($request) {
                        if (urldecode($request->payment_method) === 'VISA') {
                            if (!in_array($value, [0, 1])) {
                                $fail('validation.in_array')->translate([
                                    'attribute' => $attribute,
                                    'other' => '[0, 1]'
                                ]);
                            }
                        }
                    },
                ],
                */
            ]);

            if (!$server->shared) {
                $server->update([
                    'enabled' => 0
                ]);
            }

            $paymentMethod = PaymentMethods::where([
                'name' => $request->payment_method,
            ])
                ->first();

            $subTotal = 0;

            if ($paymentMethod->name !== 'FREE') {
                if ($tariff->discount) {
                    $subTotal += (int)round($tariff->amount - ($tariff->amount / 100 * $tariff->discount));
                } else {
                    $subTotal += (int)round($tariff->amount);
                }

                $tariffCourse = floatval($tariff->currency->course);

                if ($request->services) {
                    $services = AdditionalServices::with(['currency', 'translations'])
                        ->whereIn('id', $request->services)
                        ->get(['id', 'name', 'price_month', 'price_add_to_site', 'currency_id']);

                    $additionalPrices = [];

                    foreach ($services as $key => $service) {
                        $serviceCourse = floatval($service->currency->course);
                        $servicePriceMonth = floatval($service->price_month);
                        $servicePriceAddToSite = floatval($service->price_add_to_site);

                        if ($serviceCourse < $tariffCourse) {
                            if ($tariffCourse > 1) {
                                $servicePriceMonth = round($servicePriceMonth / $tariffCourse, 2);
                                $servicePriceAddToSite = round($servicePriceAddToSite / $tariffCourse, 2);
                            } elseif ($tariffCourse < 1) {
                                $servicePriceMonth = round($servicePriceMonth * $tariffCourse, 2);
                                $servicePriceAddToSite = round($servicePriceAddToSite * $tariffCourse, 2);
                            }
                        } elseif ($serviceCourse > $tariffCourse) {
                            if ($serviceCourse > 1) {
                                $servicePriceMonth = round($servicePriceMonth / $serviceCourse, 2);
                                $servicePriceAddToSite = round($servicePriceAddToSite / $serviceCourse, 2);
                            } elseif ($serviceCourse < 1) {
                                $servicePriceMonth = round($servicePriceMonth * $serviceCourse, 2);
                                $servicePriceAddToSite = round($servicePriceAddToSite * $serviceCourse, 2);
                            }
                        }

                        $subTotal += $servicePriceAddToSite ? $servicePriceAddToSite : $servicePriceMonth;
                        $additionalPrices[] = $servicePriceAddToSite ? $servicePriceAddToSite : $servicePriceMonth;

                        $services[$key] = $service->translate(app()->getLocale());
                        $services[$key] = json_decode(json_encode($services[$key]), true);
                    }
                    $services = $services->toArray();
                }

                /*
                 * Possible taxes block
                 */
            }

            $total = $subTotal;

            if ($siteIsNew) {
                $interval = '3 months';
            } else {
                $interval = '1 month';

                $lastOrder = Orders::with('paymentMethod')
                    ->where([
                        'site_id' => $site->id,
                        ])
                    ->orderByDesc('created_at')
                    ->first();


                $siteIsFree = isset($lastOrder) && $lastOrder && ($lastOrder->paymentMethod->name === 'FREE');

                if ($siteIsFree) {
                    $interval = '3 months';
                }
            }

            if ($paymentMethod->name === 'FREE' && !$request->user()->hasRole('admin')) {
                $interval = setting('site.trial_period') . ' days';
            }

            $order = new Orders($request->except(['_token', 'industry_id', 'free-domain', 'custom-domain', 'services']));

            $order->payment_method_id = $paymentMethod->id;
            $order->subtotal = $paymentMethod->name === 'FREE' ? 0 : $subTotal * (int)$interval;
            $order->total = $paymentMethod->name === 'FREE' ? 0 : $total * (int)$interval;
            $order->currency_id = $tariff->currency_id;

            switch ($request->payment_method) {
                case 'IBAN':
                    $statusToSet = 'ibanwaiting';
                    break;
                case 'FREE':
                    $statusToSet = 'success';
                    break;
                default:
                    $statusToSet = 'created';
                    break;
            }

            $orderStatus = OrderStatuses::where(['status' => $statusToSet])
                ->firstOrFail();

            $order->order_status_id = $orderStatus->id;

            $order->save();

            if ($paymentMethod->name !== 'FREE' && $request->user()->referral_id) {
                $refPaymentData = [
                    'user_id' => $request->user()->id,
                    'referral_id' => $request->user()->referral_id,
                    'tariff_id' => $tariff->id,
                    'order_id' => $order->id,
                    'status' => $orderStatus->status === 'success' ? 'active' : 'waiting',
                    'amount' => ($subTotal / 100 * setting('site.referral_percent')) * (int)$interval,
                ];

                (new ReferralPayments($refPaymentData))->save();

                $order->subtotal -= $refPaymentData['amount'];
                $order->save();
            }

            if (isset($services)) {
                foreach ($services as $service) {
                    $orderService = new OrderServices([
                        'order_id' => $order->id,
                        'additional_service_id' => $service['id'],
                    ]);

                    $orderService->save();
                }
            }

            $orderedService = Services::with('translations')
                ->find($request->service_id)->translate(app()->getLocale());
            $orderedService = json_decode(json_encode($orderedService), true);

            $bridge = DataBridges::updateOrCreate([
                'user_id' => $request->user()->id,
            ], [
                'uniqid' => $request->user()->id . '_' . uniqid('', true),
                'bridge_data' => json_encode($request->all()),
            ]);
            $bridge->save();

            $request->merge([
                'server_id' => $server->id,
                'domain' => $domain,
                'siteIsNew' => $siteIsNew,
                'interval' => $interval,
                'order_id' => $order->id,
                'uniqid' => $bridge->uniqid,
            ]);

            $bridge->bridge_data = json_encode($request->all());
            $bridge->save();

            $bridgeCriteria = explode('_', $bridge['uniqid']);

            $redirectParams = [
                'userId' => $bridgeCriteria[0],
                'uniqId' => $bridgeCriteria[1],
            ];

            $request->session()->put('initialData', $request->all());
            $request->session()->save();

            $invoiceData = [];

            if ($paymentMethod->name !== 'FREE') {
                $invoiceData['merchantAccount'] = env($this->wayForPayPrefix . 'WAYFORPAY_ACCOUNT');
                $invoiceData['merchantDomainName'] = parse_url(env('APP_URL'), PHP_URL_HOST);
                $invoiceData['apiVersion'] = 1;
                $invoiceData['language'] = app()->getLocale() === 'uk' ? 'UA' : strtoupper(app()->getLocale());
                $invoiceData['notifyMethod'] = 'all';
                $invoiceData['serviceUrl'] = route('serviceurl');
                $invoiceData['orderReference'] = (string)$order->id;

                if (env($this->wayForPayPrefix . 'WAYFORPAY_TEST_MODE')) {
                    $invoiceData['orderReference'] .= '.' . Str::random(8);
                }

                $invoiceData['orderDate'] = strtotime($order->created_at);
                $invoiceData['amount'] = $order->total;
                $invoiceData['currency'] = $tariff->currency->code;
                $invoiceData['productName'] = $invoiceData['productPrice'] = $invoiceData['productCount'] = [];
                $invoiceData['productName'][] = $orderedService['name'] . ' ' . $request->domain;
                $invoiceData['productPrice'][] = (int)round($tariff->amount);
                $invoiceData['productCount'][] = 1;

                if (isset($services)) {
                    $invoiceData['productPrice'] = array_merge($invoiceData['productPrice'], $additionalPrices);

                    foreach ($services as $service) {
                        $invoiceData['productName'][] = $service['name'];
                        $invoiceData['productCount'][] = 1;
                    }
                }

                $splittedName = explode(' ', $request->user()->name);
                $invoiceData['clientFirstName'] = !empty($splittedName) ? (array_key_exists(1, $splittedName) ? $splittedName[1] : end($splittedName)) : 'Ivan';
                $invoiceData['clientLastName'] = !empty($splittedName) ? $splittedName[0] : 'Ivanenko';
                $invoiceData['clientEmail'] = $request->user()->email ? $request->user()->email : 'user@domain.com';
                $invoiceData['clientPhone'] = substr($request->user()->phone, 1);

                $merchantSignature = $invoiceData['merchantAccount'] . ';' . $invoiceData['merchantDomainName'] . ';' . $invoiceData['orderReference'] . ';' . $invoiceData['orderDate'] . ';' . $invoiceData['amount'] . ';' . $invoiceData['currency'] . ';' . implode(';', $invoiceData['productName']) . ';' . implode(';', $invoiceData['productCount']) . ';' . implode(';', $invoiceData['productPrice']);
                $invoiceData['merchantSignature'] = hash_hmac('md5', $merchantSignature, env($this->wayForPayPrefix . 'WAYFORPAY_SECRET'));
                $invoiceData['returnUrl'] = route('thankyou.fromapi') . '?uniqid=' . urlencode($bridge['uniqid']);
            }
            //dd($invoiceData);

            switch (urldecode($request->payment_method)) {
                case 'VISA':
                    /*
                    if ($request->has('card_id')) {
                        $card = Cards::find($request->card_id);
                    } else {
                        if ($request->main) {
                            Cards::where([
                                'user_id' => $request->user()->id,
                            ])
                                ->update([
                                    'main' => 0
                                ]);
                        }

                        $card = new Cards();
                        $card->card_number = preg_replace('#\D#', '', $request->card_number);
                        $card->cvv = $request->cvv;
                        $card->main = $request->main;

                        $validity = explode('/', $request->card_validity);

                        $card->exp_month = $validity[0];
                        $card->exp_year = $validity[1];
                        $card->user_id = $request->user()->id;

                        $card->save();
                    }

                    $invoiceData['transactionType'] = 'CHARGE';
                    $invoiceData['card'] = $card->card_number;
                    $invoiceData['expMonth'] = (string)$card->exp_month;

                    $currCent = intval(floor(date('Y') / 100) * 100);
                    $nextCent = $currCent + 100;

                    if (intval($card->exp_year) < intval(date('y'))) {
                        $cardExpYear = intval($card->exp_year) + $nextCent;
                    } else {
                        $cardExpYear = intval($card->exp_year) + $currCent;
                    }

                    $invoiceData['expYear'] = (string)$cardExpYear;
                    $invoiceData['cardCvv'] = $card->cvv;
                    $invoiceData['cardHolder'] = $request->user()->name;
                    */

                    $invoiceData['merchantTransactionType'] = 'SALE';
                    $invoiceData['merchantTransactionSecureType'] = 'AUTO';
                    $invoiceData['clientCountry'] = 'UKR';

                    if ($siteIsNew || $siteIsFree) {
                        $invoiceData['regularBehavior'] = 'preset';
                        $invoiceData['regularMode'] = 'monthly';
                        $invoiceData['regularAmount'] = round($invoiceData['amount'] / (int)$interval, 2);
                        $invoiceData['regularCount'] = 1200;
                        $invoiceData['regularOn'] = 1;
                        $invoiceData['dateNext'] = date('d.m.Y', strtotime('+' . $request->interval));
                    }

                    $dataForVISA = [
                        'processUrl' => 'https://secure.wayforpay.com/pay',
                        'invoiceData' => $invoiceData,
                        'locale' => app()->getLocale(),
                    ];

                    return view('profile.processvisa', $dataForVISA);
                    break;
                case 'IBAN':
                    $invoiceData['transactionType'] = 'CREATE_INVOICE';
                    $sendingURL = 'https://api.wayforpay.com/api';
                    break;
                case 'FREE':
                    $this->processSite($request);
                    return redirect()->route('thankyou', $redirectParams);
                    break;
            }

            $invoiceResponse = Http::withOptions(['verify' => false])
                ->retry(3, 200)
                ->timeout(30)
                ->post($sendingURL, $invoiceData);

            //Log::debug('Request data are: ' . print_r($invoiceData, true));

            $invoiceResponseData = json_decode($invoiceResponse->body(), true);

            if ($invoiceResponse->status() == 200 && is_array($invoiceResponseData)) {
                switch (urldecode($request->payment_method)) {
                    case 'VISA':
                        if ($invoiceResponseData['reasonCode'] == 5100 && $invoiceResponseData['reason'] == 'Wait 3ds data') {
                            $request->session()->put('authTicket', $invoiceResponseData['authTicket']);
                            $request->session()->save();

                            $dataFor3DS = [
                                'd3AcsUrl' => $invoiceResponseData['d3AcsUrl'],
                                'PaReq' => $invoiceResponseData['d3Pareq'],
                                'MD' => $invoiceResponseData['d3Md'],
                                'TempUrl' => route('temp3dsresponse'),
                                'locale' => app()->getLocale(),
                            ];

                            return view('profile.process3ds', $dataFor3DS);
                        }

                        if ($siteIsNew) {
                            $this->setRecurringPayments($order->id);
                        }

                        if ($request->session()->has('order_id')) {
                            $request->session()->put('order_id', $order->id);
                            $request->session()->save();
                        }

                        $this->processSite($request);

                        return redirect()->route('thankyou', $redirectParams);
                        break;
                    case 'IBAN':
                        if (array_key_exists('reasonCode', $invoiceResponseData) && $invoiceResponseData['reasonCode'] == 1100) {
                            $this->processSite($request);

                            if (array_key_exists('invoiceUrl', $invoiceResponseData)) {
                                return redirect($invoiceResponseData['invoiceUrl']);
                            }
                        } else {
                            //Log::debug($invoiceResponseData['reason']);

                            $server->enabled = 1;
                            $server->save();

                            return redirect()
                                ->back()
                                ->withInput()
                                ->withErrors([
                                    'generalErrors' => [
                                        'payment_rejection_reason' => $invoiceResponseData['reason'],
                                    ]
                                ]);
                        }
                        break;
                }
            } else {
                return redirect()
                    ->back()
                    ->withInput();
            }
        } else {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'generalErrors' => [
                        'no_free_servers' => __('To create a project, please contact support!'),
                    ]
                ]);
        }
    }

    public function serviceURL()
    {
        $json = file_get_contents('php://input');
        $request = json_decode($json, true);

        $hashHMACData = $request['merchantAccount'] . ';' . $request['orderReference'] . ';' . $request['amount'] . ';' . $request['currency'] . ';' . $request['authCode'] . ';' . $request['cardPan'] . ';' . $request['transactionStatus'] . ';' . $request['reasonCode'];
        $hashHMAC = hash_hmac('md5', $hashHMACData, env($this->wayForPayPrefix . 'WAYFORPAY_SECRET'));

        $data = [];
        $data['orderReference'] = $request['orderReference'];
        $data['status'] = 'accept';
        $data['time'] = time();

        if ($hashHMAC === $request['merchantSignature']) {
            if ($request['reasonCode'] == 1100) {
                switch ($request['transactionStatus']) {
                    case 'Approved':
                        $orderStatus = OrderStatuses::where(['status' => 'success'])
                            ->firstOrFail();

                        $order = Orders::find((int)$data['orderReference']);

                        if (strpos($data['orderReference'], '_WFPREG') !== false) {
                            $newOrderAttrs = $order->getAttributes();

                            unset($newOrderAttrs['id'], $newOrderAttrs['created_at'], $newOrderAttrs['updated_at']);

                            $newOrder = new Orders();
                            $newOrder->fill($newOrderAttrs);
                            $newOrder->save();

                            if ($order->site_id) {
                                $site = Sites::find($order->site_id);
                                $site->expires_at = date('Y-m-d', strtotime('+3 months', strtotime($site->expires_at)));
                                $site->enabled = 1;
                                $site->save();

                                $server = Servers::find($site->server_id);
                                $industry = SiteIndustries::find($site->industry_id);

                                $this->createSite($site, $server, $industry);
                            }
                        } else {
                            $order->order_status_id = $orderStatus->id;
                            $order->save();
                        }

                        break;
                    case 'Refunded':
                        break;
                }
            }
        }

        $signature = implode(';', $data);
        $data['signature'] = hash_hmac('md5', $signature, env($this->wayForPayPrefix . 'WAYFORPAY_SECRET'));

        return response()->json($data);
    }

    public function getTemp3DSResponse(Request $request)
    {
        $authTicket = $request->session()->get('authTicket');
        $request->session()->forget('authTicket');
        $request->session()->save();

        if ($request->has('PaRes') && $request->has('MD')) {
            $temp3DSData = [
                'transactionType' => 'COMPLETE_3DS',
                'authorization_ticket' => $authTicket,
                'd3ds_md' => $request->MD,
                'd3ds_pares' => $request->PaRes,
                'apiVersion' => 1,
            ];

            $temp3DSResponse = Http::withOptions(['verify' => false])
                ->retry(3, 200)
                ->timeout(30)
                ->post('https://api.wayforpay.com/api', $temp3DSData);

            $temp3DSResponseData = json_decode($temp3DSResponse->body(), true);

            $this->setRecurringPayments($temp3DSResponseData['orderReference']);

            $this->processSite($request);

            return redirect()->route('thankyou');
        }
    }
}
