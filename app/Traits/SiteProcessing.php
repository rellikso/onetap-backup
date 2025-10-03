<?php
namespace App\Traits;

use App\Models\AdditionalServices;
use App\Models\DataBridges;
use App\Models\GitBranches;
use App\Models\Orders;
use App\Models\Servers;
use App\Models\SiteIndustries;
use App\Models\Sites;
use App\Models\SiteServices;
use App\Models\Tariffs;
use App\Models\User;
use App\Models\UserSites;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait SiteProcessing {
    public function processSite(Request $request)
    {
        $initialData = Session::get('initialData');

        $bridgeCriteria = explode('_', ($request->uniqid));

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

        $server = Servers::find($request->server_id, ['id', 'node_url']);

        $site = Sites::where(['domain' => $request->domain])
            ->first();

        if (!$site) {
            $site = new Sites([
                'domain' => $request->domain,
                'server_id' => $server->id,
                'service_id' => $request->service_id,
                'industry_id' => $request->industry_id,
                'expires_at' => date('Y-m-d'),
                'app_store_url' => setting('site.app_store_url'),
                'google_play_url' => asset('/assets/apk/app-demo-release.apk'),
            ]
        );

            $site->save();
        }

        $baseDate = ($site->expires_at && Carbon::parse($site->expires_at)->isFuture())
            ? Carbon::parse($site->expires_at)
            : Carbon::now();

        $site->expires_at = $baseDate->add($request->interval)->toDateString();
        $site->save();

        $order = Orders::find($request->order_id);
        $order->site_id = $site->id;
        $order->save();

        $request->merge(['order_id' => $order->id]);
        $request->session()->put('initialData', $request->all());
        $request->session()->save();

        $bridge->bridge_data = json_encode($request->all());
        $bridge->save();

        if ($request->siteIsNew) {
            if ($request->services) {
                $services = AdditionalServices::whereIn('id', $request->services)
                    ->pluck('id')
                    ->toArray();

                foreach ($services as $service) {
                    $siteService = new SiteServices([
                        'site_id' => $site->id,
                        'additional_service_id' => $service['id'],
                    ]);

                    $siteService->save();
                }
            }

            $userSite = new UserSites([
                'user_id' => $request->user()->id,
                'site_id' => $site->id,
            ]);

            $userSite->save();
        }

        $industry = SiteIndustries::find($site->industry_id, ['id', 'git_branch']);
        $tariff = Tariffs::find($order->tariff_id);
        $gitBranch = GitBranches::where([
            'tariff_id' => $tariff->id,
            'industry_id' => $industry->id,
        ])
            ->first(['git_branch']);

        $response = $this->createSite($site, $server, ($gitBranch ? $gitBranch : $industry));

        $responseData = json_decode($response->body(), true);

        if ($response->status() == 200 && is_array($responseData)) {
            if ($request->siteIsNew) {
                $siteUpdate = false;

                if (array_key_exists('ftp_login', $responseData)) {
                    $site->ftp_login = $responseData['ftp_login'];
                    $siteUpdate = true;
                }

                if (array_key_exists('ftp_password', $responseData)) {
                    $site->ftp_password = $responseData['ftp_password'];
                    $siteUpdate = true;
                }

                if (array_key_exists('db_login', $responseData)) {
                    $site->db_login = $responseData['db_login'];
                    $siteUpdate = true;
                }

                if (array_key_exists('db_password', $responseData)) {
                    $site->db_password = $responseData['db_password'];
                    $siteUpdate = true;
                }

                if (array_key_exists('admin_password', $responseData)) {
                    $site->admin_password = $responseData['admin_password'];
                    $siteUpdate = true;
                }

                if (array_key_exists('client_password', $responseData)) {
                    $request->merge(['client_password' => $responseData['client_password']]);
                    $request->session()->put('initialData', $request->all());
                    $request->session()->save();

                    $bridge->bridge_data = json_encode($request->all());
                    $bridge->save();
                }

                if ($siteUpdate) {
                    $site->save();
                }
            }
        }

        $server->enabled = 1;
        $server->save();
    }

    public function createSite($site, $server, $industry)
    {
        $data = $site->attributesToArray();

        $data = [
            'domain' => $data['domain'],
            'expires_at' => $data['expires_at'],
            'git_repo' => env('GIT_REPO_URL'),
            'git_branch' => $industry->git_branch,
        ];

        $response = Http::withOptions([
            'verify' => false,
            'timeout' => 180
        ])
            ->retry(3, 200)
            ->post($server->node_url . '/api/addsite', $data);

        return $response;
    }

    public function deleteSite($domain)
    {
        $site = Sites::where([
                'domain' => $domain
            ])
            ->first('server_id');

        $server = Servers::where([
            'id' => $site->server_id,
        ])
            ->first('node_url');

        $response = Http::withOptions([
            'verify' => false,
            'timeout' => 180
        ])
            ->retry(3, 200)
            ->post($server->node_url . '/api/deletesite', ['domain' => $domain]);
    }

    public function setRecurringPayments($orderId)
    {
        $initialData = Session::get('initialData');
        $order = Orders::find((int)$orderId);
        $tariff = Tariffs::with('currency')
            ->findOrFail($order->tariff_id);

        $invoiceData = [
            'merchantAccount' => env($this->wayForPayPrefix . 'WAYFORPAY_ACCOUNT'),
            'merchantPassword' => env($this->wayForPayPrefix . 'WAYFORPAY_MERCHANT_PASSWORD'),
            'requestType' => 'CHANGE',
            'regularMode' => 'monthly',
            'amount' => round($order->total / 3, 2),
            'currency' => $tariff->currency->code,
            'dateBegin' => date('d.m.Y', strtotime('+3 months')),
            'dateEnd' => date('d.m.Y', strtotime('+100 years 3 months')),
            'orderReference' => $order->id,
        ];

        if (env($this->wayForPayPrefix . 'WAYFORPAY_TEST_MODE')) {
            $invoiceData['orderReference'] = $orderId;
        }

        //Log::debug('Request data for editing as recurring are: ' . print_r($invoiceData, true));

        $invoiceResponse = Http::withOptions([
            'verify' => false,
            'timeout' => 180,
        ])
            ->retry(3, 200)
            ->post('https://api.wayforpay.com/regularApi', $invoiceData);

        $invoiceResponseData = json_decode($invoiceResponse->body(), true);
        //Log::debug('Response data for editing as recurring are: ' . print_r($invoiceResponseData, true));
    }

    public function clearProcessData(Request $request)
    {
        DataBridges::where(['user_id' => $request->user()->id])
            ->delete();

        if ($request->session()->has('initialData')) {
            $request->session()->forget('initialData');
            $request->session()->save();
        }
    }

    public function domainCheck($domain): JsonResponse
    {
        try {
            $domainCheck = Http::withHeaders([
                'Accept' => 'application/dns-json',
            ])
            ->withOptions([
                'verify' => false, // Отключаем проверку SSL сертификатов для локальной разработки
            ])
            ->get('https://cloudflare-dns.com/dns-query?name=' . $domain . '&type=A');

            $domainCheckSuccess = true;

            if ($domainCheck->successful()) {
                $domainResult = json_decode($domainCheck->body(), true);

                if (array_key_exists('Answer', $domainResult)) {
                    foreach ($domainResult['Answer'] as $answer) {
                        if (array_key_exists('data', $answer) && filter_var($answer['data'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                            $domainCheckSuccess = false;
                        }
                    }
                }
            } else {
                $domainCheckSuccess = false;
            }
        } catch (\Exception $e) {
            // В случае ошибки (например, проблемы с SSL) считаем домен доступным
            // Это позволит продолжить работу в локальной среде разработки
            $domainCheckSuccess = true;
            \Log::error('Domain check failed: ' . $e->getMessage());
        }

        return response()
            ->json(['available' => $domainCheckSuccess]);
    }
}
