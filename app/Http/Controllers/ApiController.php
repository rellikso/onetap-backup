<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAIArticleRequest;
use App\Models\BlogArticles;
use App\Models\BlogCategories;
use App\Models\BlogCategoryArticles;
use App\Models\CommentLikes;
use App\Models\Servers;
use App\Models\Sites;
use App\Models\User;
use App\Models\Withdrawals;
use App\Notifications\BalanceIsExceeded;
use App\Notifications\NewWithdrawalNotification;
use App\Notifications\NoFreeServersNotification;
use App\Services\OrderService;
use App\Services\SshService as SSH;
use App\Traits\SiteProcessing;
use Daaner\TurboSMS\Facades\TurboSMS;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;
use TCG\Voyager\Http\Controllers\VoyagerBaseController;
use TCG\Voyager\Models\Translation;

class ApiController extends VoyagerBaseController
{
    use SiteProcessing;

    private function getKeyData(){
        $nowTime = time();
        $data = [
            'request_token'	=>	md5($nowTime . md5(env('AAPANEL_SECRET'))),
            'request_time'	=>	$nowTime
        ];

        return $data;
    }

    private function getData($url, $data, $timeout = 60)
    {
        $cookie_file = 'cookies/' . md5(env('AAPANEL_URL')) . '.cookie';

        if(!Storage::disk('aapanel')->exists($cookie_file)) {
            Storage::disk('aapanel')->put($cookie_file, '', 'private');
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }

    public function getLogs()
    {
        $url = env('AAPANEL_URL') . '/data?action=getData';

        $p_data = $this->GetKeyData();
        $p_data['table'] = 'logs';
        $p_data['limit'] = 10;
        $p_data['tojs'] = 'test';

        $result = $this->getData($url, $p_data);
        $data = json_decode($result,true);

        return $data;
    }

    public function getSiteInfo(Request $request)
    {
        $request->validate([
            'domain' => 'required|string|exists:sites,domain',
        ]);

        $site = Sites::with([
            'user',
            'orders' => function ($query) {
                $query
                    ->with('tariff')
                    ->orderByDesc('created_at')
                    ->limit(1);
            },
            ])
            ->where(['domain' => $request->domain])
            ->firstOrFail(['id', 'expires_at']);
        
        if ($site) {
            $result = [
                'domain' => $request->domain,
                'expiration_date' => $site->expires_at,
                'days_left' => now()->diffInDays($site->expires_at),
                'extend_url' => route('profile.extend', ['id' => $site->id]),
                'tariff' => $site->orders[0]->tariff->name,
                'owner' => $site->user->name,
            ];
        } else {
            $result = [
                'error' => 'No site found for domain ' . $request->domain . '!'
            ];
        }

        return response()->json($result);
    }

    public function addSite(Request $request)
    {
        $server = Servers::find($request->server_id);

        if ($server) {
            $response = Http::withOptions(['verify' => false])
                ->post($server->url . route('adddomain', [], false), $data);

            $responseData = json_decode($response->body(), true);

            if (is_array($responseData)) {
                $site = Sites::find($request->id);

                foreach($responseData as $key => $value) {
                    $site->$key = $value;
                }

                $site->save();
            }
        }
        /*$url = env('AAPANEL_URL') . '/site?action=AddSite';

        $p_data = $this->GetKeyData();
        $p_data['webname'] = '{"domain":"ometap.maxopen.com.ua","domainlist":[],"count":0}';
        $p_data['path'] = '/www/wwwroot/ometap.maxopen.com.ua';
        $p_data['type_id'] = 0;
        $p_data['type'] = 'PHP';
        $p_data['version'] = 74;
        $p_data['port'] = 80;
        $p_data['ps'] = 'ometap.maxopen.com.ua';
        $p_data['ftp'] = 'true';
        $p_data['ftp_username'] = 'onetap';
        $p_data['ftp_password'] = md5('onetap');
        $p_data['sql'] = 'true';
        $p_data['codeing'] = 'utf8mb4';
        $p_data['datauser'] = 'onetap';
        $p_data['datapassword'] = md5('onetap');

        $result = $this->getData($url, $p_data);
        $data = json_decode($result,true);

        return $data;*/
    }

    public function deleteSite()
    {
        $url = env('AAPANEL_URL') . '/site?action=DeleteSite';

        $p_data = $this->GetKeyData();
        $p_data['id'] = 4;
        $p_data['webname'] = 'ometap.maxopen.com.ua';
        $p_data['ftp'] = 1;
        $p_data['database'] = 1;
        $p_data['path'] = 1;

        $result = $this->getData($url, $p_data);
        $data = json_decode($result,true);

        return $data;
    }

    public function setSiteExpirationDate()
    {
        $url = env('AAPANEL_URL') . '/site?action=SetEdate';

        $p_data = $this->GetKeyData();
        $p_data['id'] = 4;
        $p_data['edate'] = '2024-08-28';

        $result = $this->getData($url, $p_data);
        $data = json_decode($result,true);

        return $data;
    }

    public function uploadSiteFromFile()
    {
        $username = 'oskiller';
        $password = 'Dct ,f,s - ,kz';
        $id = 'OSKiller';
        config(['remote.connections.' . $id => [
            'host' => '127.0.0.1:22',
            'username' => $username,
            'password' => $password,
            'key' => '',
            'keytext' => '',
            'keyphrase' => '',
            'agent' => '',
            'timeout' => 0,
        ]]);

        $connection = SSH::into($id);

        if (!file_exists('/stuff/install/testdir') && !is_dir('/stuff/install/testdir')) {
            $output = $connection->run('mkdir /stuff/install/testdir');
            dump($output);
        }

        if (!file_exists('/stuff/install/testdir/opencart-4.0.2.3.zip') && !is_file('/stuff/install/testdir/opencart-4.0.2.3.zip')) {
            $output = $connection->run([
                'cp /stuff/install/opencart-4.0.2.3.zip /stuff/install/testdir/opencart-4.0.2.3.zip',
                'unzip -uo /stuff/install/testdir/opencart-4.0.2.3.zip -d /stuff/install/testdir',
                ]);

            dd($output);
        }
    }

    #[OA\Post(
        path: '/api/checklogin',
        summary: 'Check user login by phone number',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['phone'],
                properties: [
                    new OA\Property(property: 'phone', type: 'string', example: '+380987654321'),
                    new OA\Property(property: 'referral_code', type: 'string', example: 'ABC123')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Может быть успех или тестовый ответ',
                content: new OA\JsonContent(
                    oneOf: [
                        new OA\Schema(
                            type: 'object',
                            example: ['success' => true]
                        ),
                        new OA\Schema(
                            type: 'object',
                            example: [
                                'success' => false,
                                'result' => [
                                    'url' => 'https://api.turbosms.ua/message/send.json',
                                    'body' => [
                                        'recipients' => ['380966873554'],
                                        'sms' => [
                                            'sender' => 'OneTap',
                                            'text' => 'Ваш пароль - 4807.'
                                        ]
                                    ]
                                ],
                                'info' => 'Режим тестування надсилання'
                            ]
                        )
                    ]
                )
            )
        ]
    )]
    public function checkLogin(Request $request)
    {
        if ($request->has('phone') && $request->phone) {
            $phone = preg_replace('/[^\d\+]/', '', $request->phone);
            $user = User::firstOrNew(['phone' => $phone]);
            $user->save();

            if ($request->has('referral_code') && $request->referral_code && $user->wasRecentlyCreated) {
                $referral = User::where([
                    'referral_code' => $request->referral_code
                ])
                    ->first('id');

                $user->update(['referral_id' => $referral->id]);
            }

            $generateNewCode = true;
            //$generateNewCode = !$user->two_factor_expires_at || $user->two_factor_expires_at < date('Y-m-d H:i:s');

            if ($generateNewCode) {
                $twoFactorCode = rand(1000, 9999);
                $user->generateTwoFactorCode($twoFactorCode);

                $isSent = TurboSMS::sendMessages($request->phone, __('auth.sent-password', [
                    'code' => $twoFactorCode,
                    //'minutes' => setting('site.password_validity_term')
                ]));

                if (array_key_exists('result', $isSent) && array_key_exists(0, $isSent['result']) && (array_key_exists('response_code', $isSent['result'][0]) && $isSent['result'][0]['response_code'] == 203) && (array_key_exists('response_status', $isSent['result'][0]) && $isSent['result'][0]['response_status'] == 'REQUIRED_BALANCE')) {
                    Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
                        ->notify(new BalanceIsExceeded());
                }
            } else {
                $isSent = ['success' => true];
            }

            return response()->json($isSent);
        }
    }

    #[OA\Post(
        path: '/api/withdrawal',
        summary: 'Создание заявки на вывод средств',
        description: 'Создаёт новую заявку на вывод средств и отправляет уведомление в Telegram.',
        security: [['sanctumAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    '_token',
                    'user_id',
                    'currency_id',
                    'withdrawal_method_id',
                    'card_number',
                    'card_holder_name',
                    'amount',
                ],
                properties: [
                    new OA\Property(
                        property: '_token',
                        type: 'string',
                        example: 'j1m2PjKwbZZA0R67kwdLM7gQP74LsgPv1wPl3sTS'
                    ),
                    new OA\Property(
                        property: 'user_id',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'currency_id',
                        type: 'integer',
                        example: 2
                    ),
                    new OA\Property(
                        property: 'withdrawal_method_id',
                        type: 'integer',
                        example: 3
                    ),
                    new OA\Property(
                        property: 'card_number',
                        type: 'string',
                        example: '1234 5678 9012 3456'
                    ),
                    new OA\Property(
                        property: 'card_holder_name',
                        type: 'string',
                        example: 'IVAN IVANOV'
                    ),
                    new OA\Property(
                        property: 'amount',
                        type: 'number',
                        format: 'float',
                        example: 1000.50
                    ),
                ]
            )
        ),
        tags: ['Withdrawals'],
        responses: [
            new OA\Response(
            response: Response::HTTP_OK,
            description: 'Заявка успешно создана',
            content: new OA\JsonContent(
                type: 'object',
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Success'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            example: [
                                'id' => 1,
                                'user_id' => 1,
                                'currency_id' => 2,
                                'withdrawal_method_id' => 3,
                                'card_number' => '1234 5678 9012 3456',
                                'card_holder_name' => 'IVAN IVANOV',
                                'amount' => 1000.50,
                                'created_at' => '2025-08-07 10:30:00',
                                'updated_at' => '2025-08-07 10:30:00',
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: Response::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Ошибка валидации',
                content: new OA\JsonContent(
                    type: 'object',
                    example: [
                        'errors' => [
                            'amount' => ['The amount must be at least 50.']
                        ]
                    ]
                )
            ),
            new OA\Response(
                response: Response::HTTP_UNAUTHORIZED,
                description: 'Ошибка авторизации',
                content: new OA\JsonContent(
                    type: 'object',
                    example: [
                        'message' => 'Unauthenticated.'
                    ]
                )
            )
        ]
    )]
    public function addWithdrawal(Request $request)
    {
        try {
            $request->validate([
                '_token' => 'required',
                'user_id' => 'required|numeric|exists:users,id',
                'currency_id' => 'required|numeric|exists:currencies,id',
                'withdrawal_method_id' => 'required|numeric|exists:withdrawal_methods,id',
                'card_number' => 'required|string|size:19|regex:/^(\d{4} ){3}\d{4}$/',
                'card_holder_name' => 'required|string',
                'amount' => 'required|numeric|min:' . setting('site.min_withdrawal_amount'),
            ]);

            $withdrawal = new Withdrawals($request->all());
            $withdrawal->save();
            Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
                ->notify(new NewWithdrawalNotification($withdrawal));

            return response()->json(['message' => 'Success', 'data' => $withdrawal->attributesToArray()], 200);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    #[OA\Post(
        path: '/api/nofreeservers',
        summary: 'Notify when there are no free servers',
        tags: ['Free servers checking'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['phone'],
                properties: [
                    new OA\Property(property: 'phone', type: 'string', example: '+380123456789'),
                    new OA\Property(property: 'name', type: 'string', example: 'Максим', nullable: true),
                    new OA\Property(property: 'tariff', type: 'string', example: 'Premium', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: Response::HTTP_OK, description: 'Success'),
            new OA\Response(response: Response::HTTP_UNPROCESSABLE_ENTITY, description: 'Validation error')
        ],
    )]
    public function notifyNoFreeServers(Request $request)
    {
        try {
            Notification::route('telegram', env('TELEGRAM_CHAT_ID'))
                ->notify(new NoFreeServersNotification($request->all()));

            return response()->json(['message' => 'Success'], 200);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    #[OA\Post(
        path: '/api/getorderinfo',
        summary: 'Get order information and price breakdown',
        security: [['sanctumAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['tariff_id'],
                properties: [
                    new OA\Property(property: 'tariff_id', type: 'integer', example: 5),
                    new OA\Property(property: 'payment_method', type: 'string', example: 'FREE'),
                    new OA\Property(
                        property: 'services',
                        type: 'array',
                        items: new OA\Items(type: 'integer'),
                        example: [2, 5, 9]
                    )
                ]
            )
        ),
        tags: ['Orders'],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Order price breakdown',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'html', type: 'string', example: '<div class="create__payment-price__group"><h3>Тариф: Старт</h3><span>$0</span></div>'),
                        new OA\Property(property: 'total', type: 'string', example: '$0')
                    ]
                )
            )
        ]
    )]
    public function getOrderInfo(Request $request, OrderService $orderService)
    {
        return $orderService->getOrderInfo($request->all());
    }

    #[OA\Post(
        path: '/api/togglelike',
        summary: 'Toggle like on a comment',
        description: 'Adds or removes a like from the specified comment by the specified user. Returns the total like count.',
        security: [['sanctumAuth' => []]],
        tags: ['Comments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['user_id', 'comment_id'],
                properties: [
                    new OA\Property(property: 'user_id', type: 'integer', example: 7),
                    new OA\Property(property: 'comment_id', type: 'integer', example: 42),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Like toggled successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'count', type: 'integer', example: 5),
                    ]
                )
            ),
            new OA\Response(
                response: Response::HTTP_UNAUTHORIZED,
                description: 'Ошибка авторизации',
                content: new OA\JsonContent(
                    type: 'object',
                    example: [
                        'message' => 'Unauthenticated.'
                    ]
                )
            ),
        ]
    )]
    public function toggleLike(Request $request)
    {
        $data = $request->only(['user_id', 'comment_id']);

        $like = CommentLikes::firstOrCreate($data);

        if (!$like->wasRecentlyCreated) {
            $like->delete();
        }

        $count = CommentLikes::where(['comment_id' => $request->comment_id])
            ->count();

        return response()
            ->json(['count' => $count], 200);
    }

    #[OA\Post(
        path: '/api/storeaiarticle',
        summary: 'Store AI-generated blog article',
        description: 'Stores a blog article generated by AI, with support for multilingual content, categories, and images.',
        tags: ['AI Articles'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['categories', 'article'],
                properties: [
                    new OA\Property(
                        property: 'categories',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'og_image', type: 'string', format: 'url', example: 'https://example.com/image.jpg'),
                                new OA\Property(property: 'en', type: 'object',
                                    properties: [
                                        new OA\Property(property: 'name', type: 'string', example: 'AI Category EN'),
                                        new OA\Property(property: 'meta_title', type: 'string'),
                                        new OA\Property(property: 'meta_description', type: 'string'),
                                        new OA\Property(property: 'meta_keywords', type: 'string'),
                                    ]
                                ),
                                new OA\Property(property: 'uk', type: 'object',
                                    properties: [
                                        new OA\Property(property: 'name', type: 'string', example: 'AI Category UK'),
                                        new OA\Property(property: 'meta_title', type: 'string'),
                                        new OA\Property(property: 'meta_description', type: 'string'),
                                        new OA\Property(property: 'meta_keywords', type: 'string'),
                                    ]
                                ),
                                new OA\Property(property: 'ru', type: 'object',
                                    properties: [
                                        new OA\Property(property: 'name', type: 'string', example: 'AI Category RU'),
                                        new OA\Property(property: 'meta_title', type: 'string'),
                                        new OA\Property(property: 'meta_description', type: 'string'),
                                        new OA\Property(property: 'meta_keywords', type: 'string'),
                                    ]
                                ),
                            ]
                        )
                    ),
                    new OA\Property(
                        property: 'article',
                        type: 'object',
                        required: ['en', 'uk', 'ru'],
                        properties: [
                            new OA\Property(property: 'categories', type: 'array', items: new OA\Items(type: 'string', example: 'AI Category EN')),
                            new OA\Property(property: 'article_cover_en', type: 'string', format: 'url'),
                            new OA\Property(property: 'article_cover_uk', type: 'string', format: 'url'),
                            new OA\Property(property: 'article_cover_ru', type: 'string', format: 'url'),
                            new OA\Property(property: 'en', type: 'object',
                                properties: [
                                    new OA\Property(property: 'title', type: 'string'),
                                    new OA\Property(property: 'meta_title', type: 'string'),
                                    new OA\Property(property: 'meta_description', type: 'string'),
                                    new OA\Property(property: 'meta_keywords', type: 'string'),
                                    new OA\Property(property: 'intro', type: 'string'),
                                    new OA\Property(property: 'content', type: 'string'),
                                ]
                            ),
                            new OA\Property(property: 'uk', type: 'object',
                                properties: [
                                    new OA\Property(property: 'title', type: 'string'),
                                    new OA\Property(property: 'meta_title', type: 'string'),
                                    new OA\Property(property: 'meta_description', type: 'string'),
                                    new OA\Property(property: 'meta_keywords', type: 'string'),
                                    new OA\Property(property: 'intro', type: 'string'),
                                    new OA\Property(property: 'content', type: 'string'),
                                ]
                            ),
                            new OA\Property(property: 'ru', type: 'object',
                                properties: [
                                    new OA\Property(property: 'title', type: 'string'),
                                    new OA\Property(property: 'meta_title', type: 'string'),
                                    new OA\Property(property: 'meta_description', type: 'string'),
                                    new OA\Property(property: 'meta_keywords', type: 'string'),
                                    new OA\Property(property: 'intro', type: 'string'),
                                    new OA\Property(property: 'content', type: 'string'),
                                ]
                            ),
                        ]
                    ),
                ]
            )
        ),
        security: [
            ['apiToken' => []]
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Success response',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'code', type: 'string', example: 'success'),
                        new OA\Property(property: 'msg', type: 'string', example: 'Success'),
                    ]
                )
            ),
            new OA\Response(
                response: Response::HTTP_UNAUTHORIZED,
                description: 'Unauthorized',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'code', type: 'string', example: 'unauthorized'),
                        new OA\Property(property: 'msg', type: 'string', example: 'API token required.'),
                    ]
                )
            ),
            new OA\Response(
                response: Response::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation or fetch error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'code', type: 'string', example: 'error'),
                        new OA\Property(property: 'msg', type: 'string', example: 'Failed to retrieve https://example.com/image.jpg...'),
                    ]
                )
            ),
        ]
    )]
    public function storeAIArticle(StoreAIArticleRequest $request): JsonResponse
    {
        $token = $request->bearerToken();
        $message = '';

        if (!$token || $token !== str_replace('base64:', '', env('APP_KEY'))) {
            if (!$token) {
                $message = 'API token required.';
            } elseif ($token !== str_replace('base64:', '', env('APP_KEY'))) {
                $message = 'Incorrect API token provided.';
            }

            return response()->json(
                [
                    'code' => 'unauthorized',
                    'msg' => $message
                ],
                Response::HTTP_UNAUTHORIZED);
        }

        $validated = $request->validated();

        $locales = config('languages');
        $appLocale = config('app.locale');
        $blogCategoriesTable = app(BlogCategories::class)->getTable();
        $blogArticlesTable = app(BlogArticles::class)->getTable();
        $categories = [];

        foreach ($validated['categories'] as $vcategory) {
            $category = BlogCategories::firstOrCreate([
                'name' => $vcategory[$appLocale]['name'],
            ],
                $vcategory[$appLocale]
            );

            if ($category->wasRecentlyCreated) {
                $ogResponse = Http::get($vcategory['og_image']);

                if ($ogResponse->successful()) {
                    $path = str_replace('_', '-', $blogCategoriesTable) . DIRECTORY_SEPARATOR . now()->format('FY') . DIRECTORY_SEPARATOR;
                    $extension = pathinfo($vcategory['og_image'], PATHINFO_EXTENSION);

                    $filename = $this->generateFileName($vcategory['og_image'], $path);
                    $fullPath = $path . $filename . '.' . $extension;

                    Storage::disk('public')->put($fullPath, $ogResponse->body(), 'public');

                    $vcategory['og_image'] = $fullPath;

                    $category->update([
                        'og_image' => $vcategory['og_image']
                    ]);
                } else {
                    throw new HttpResponseException(response()
                        ->json([
                            'code' =>"error",
                            'msg' => 'Failed to retrieve ' . $vcategory['og_image'] . ' as og_image for category\'' . $vcategory[$appLocale]['name'] . '\'.',
                            ],
                            Response::HTTP_UNPROCESSABLE_ENTITY));
                }

                foreach ($locales as $locale) {
                    if ($locale !== $appLocale) {
                        foreach ($vcategory[$locale] as $columnName => $value) {
                            (new Translation([
                                'table_name' => $blogCategoriesTable,
                                'column_name' => $columnName,
                                'foreign_key' => $category->id,
                                'locale' => $locale,
                                'value' => $value,
                            ]))->save();

                            if ($columnName === 'name') {
                                (new Translation([
                                    'table_name' => $blogCategoriesTable,
                                    'column_name' => 'slug',
                                    'foreign_key' => $category->id,
                                    'locale' => $locale,
                                    'value' => Str::slug($value) . '-' . $category->id,
                                ]))->save();
                            }
                        }
                    }
                }
            }

            $categories[] = $category->id;
        }

        foreach ($validated['article']['categories'] as $vcategory) {
            $category = BlogCategories::where([
                'name' => $vcategory
            ])
                ->first();

            if ($category) {
                $categories[] = $category->id;
            }
        }

        unset($validated['article']['categories']);

        $tagsToRemove = ['iframe', 'style', 'noscript'];

        foreach ($validated['article'] as $locale => $data) {
            if (in_array($locale, config('languages'))) {
                foreach (['intro', 'content'] as $field) {
                    foreach ($tagsToRemove as $tag) {
                        $validated['article'][$locale][$field] = preg_replace('#<' . $tag . '\b[^>]*>(.*?)(</' . $tag . '>)?#is', '', $data[$field]);
                    }

                    preg_match_all('#<img[^<>]+src=[\'"][^\'"]+[\'"][^<>]*>#is', $data[$field], $imgSrcs);

                    if (!empty($imgSrcs[0])) {
                        foreach ($imgSrcs[0] as $imgSrc) {
                            preg_match('#(?<=src=[\'"])[^\'"]+(?=[\'"])#is', $imgSrc, $srcs);

                            if (!empty($srcs)) {
                                $srcResponse = Http::get($srcs[0]);

                                if ($srcResponse->successful()) {
                                    $path = str_replace('_', '-', $blogArticlesTable) . DIRECTORY_SEPARATOR . now()->format('FY') . DIRECTORY_SEPARATOR;
                                    $extension = pathinfo($srcs[0], PATHINFO_EXTENSION);

                                    $filename = $this->generateFileName($srcs[0], $path);
                                    $fullPath = $path . $filename . '.' . $extension;

                                    Storage::disk('public')->put($fullPath, $srcResponse->body(), 'public');

                                    $data[$field] = str_replace($srcs[0], Storage::disk('public')->url($fullPath), $data[$field]);
                                    $validated['article'][$locale][$field] = $data[$field];
                                } else {
                                    throw new HttpResponseException(response()
                                        ->json([
                                            'code' => 'error',
                                            'msg' => 'Failed to retrieve ' . $srcs[0] . ' as one of article text images for ' . $locale . '.',
                                            ],
                                            Response::HTTP_UNPROCESSABLE_ENTITY));
                                }
                            }
                        }
                    }
                }
            } elseif (Str::startsWith($locale, 'article_cover_')) {
                $intLocale = Str::after($locale, 'article_cover_');
                $articleCoverResponse = Http::get($data);

                if ($articleCoverResponse->successful()) {
                    $path = str_replace('_', '-', $blogArticlesTable) . DIRECTORY_SEPARATOR . now()->format('FY') . DIRECTORY_SEPARATOR;
                    $extension = pathinfo($srcs[0], PATHINFO_EXTENSION);

                    $filename = $this->generateFileName($srcs[0], $path);
                    $fullPath = $path . $filename . '.' . $extension;

                    Storage::disk('public')->put($fullPath, $articleCoverResponse->body(), 'public');

                    $data = $fullPath;
                } else {
                    throw new HttpResponseException(response()
                        ->json([
                            'code' =>"error",
                            'msg' => 'Failed to retrieve ' . $data . ' as an article cover image for ' . $intLocale . '.',
                            ],
                            Response::HTTP_UNPROCESSABLE_ENTITY));
                }

                $validated['article'][$locale] = $data;
            }
        }

        $article = BlogArticles::firstOrCreate([
            'title' => $validated['article'][$appLocale]['title'],
        ],
            $validated['article'][$appLocale]
        );

        if ($article->wasRecentlyCreated) {
            foreach ($validated['article'] as $locale => $data) {
                if (in_array($locale, config('languages'))) {
                    if ($locale !== $appLocale) {
                        foreach ($data as $columnName => $value) {
                            (new Translation([
                                'table_name' => $blogArticlesTable,
                                'column_name' => $columnName,
                                'foreign_key' => $article->id,
                                'locale' => $locale,
                                'value' => $value,
                            ]))->save();

                            if ($columnName === 'title') {
                                (new Translation([
                                    'table_name' => $blogArticlesTable,
                                    'column_name' => 'slug',
                                    'foreign_key' => $article->id,
                                    'locale' => $locale,
                                    'value' => Str::slug($value) . '-' . $article->id,
                                ]))->save();
                            }
                        }
                    }
                } elseif (Str::startsWith($locale, 'article_cover_')) {
                    $article->update([
                        $locale => $data
                    ]);
                }
            }

            foreach ($categories as $category) {
                (new BlogCategoryArticles([
                    'blog_category_id' => $category,
                    'blog_article_id' => $article->id,
                ]))
                    ->save();
            }
        }

        return response()
            ->json([
                'code' => 'success',
                'msg' => 'Success'
            ],
                Response::HTTP_OK);
    }

    #[OA\Post(
        path: '/api/setclientparams',
        summary: 'Set client links and files',
        tags: ['Client parameters'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['domain'],
                    properties: [
                        new OA\Property(property: 'domain', type: 'string', example: 'example.com'),
                        new OA\Property(property: 'tg_channel_url', type: 'string', format: 'url', example: 'https://t.me/example'),
                        new OA\Property(property: 'google_play_url', type: 'string', format: 'url', example: 'https://play.google.com/store/apps/details?id=com.example.app'),
                        new OA\Property(property: 'app_store_url', type: 'string', format: 'url', example: 'https://apps.apple.com/app/id1234567890'),
                        new OA\Property(property: 'direct_app_url', type: 'string', format: 'url', example: 'https://example.com/path/app.apk'),
                        new OA\Property(
                            property: 'direct_file',
                            type: 'string',
                            format: 'binary',
                            description: 'Upload APK/IPA/ZIP file'
                        ),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Client parameters updated',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'errors', type: 'object'),
                    ]
                )
            )
        ],
    )]
    public function setClientParams(Request $request)
    {
        try {
            $request->validate([
                'domain' => [
                    'required',
                    'string',
                    'exists:sites,domain',
                ],
                'tg_channel_url' => [
                    'nullable',
                    'url',
                    'regex:#^http(s)?://t.me/[^/]+$#',
                ],
                'google_play_url' => [
                    'nullable',
                    'url',
                    'regex:#^http(s)?://play.google.com/store/.+\?id=.+$#',
                ],
                'app_store_url' => [
                    'nullable',
                    'url',
                    'regex:#^http(s)?://(.+\.)?apple.com/.+$#',
                ],
                'direct_app_url' => [
                    'nullable',
                    'url',
                    'prohibits:direct_file',
                ],
                'direct_file' => [
                    'nullable',
                    'file',
                    'mimes:apk,ipa,zip',
                    'prohibits:direct_app_url',
                ],
            ]);

            $fields = [
                'tg_channel_url',
                'google_play_url',
                'app_store_url',
                'direct_app_url',
            ];

            $data = [];
            foreach ($fields as $field) {
                $data[$field] = $request->has($field) ? $request->input($field) : null;
            }

            if ($request->hasFile('direct_file')) {
                $path = 'sites' . DIRECTORY_SEPARATOR . now()->format('FY') . DIRECTORY_SEPARATOR;
                $url = $request->file('direct_file')->getClientOriginalName() . '.' . $request->file('direct_file')->getClientOriginalExtension();
                $filename = $this->generateFileName($url, $path);
                $path .= $filename . '.' . $request->file('direct_file')->getClientOriginalExtension();

                Storage::disk('public')
                    ->put($path, file_get_contents($request->file('direct_file')), 'public');
                $data['direct_app_url'] = $path;
            }

            $site = Sites::where('domain', $request->input('domain'))
                ->first();
            $directAppURL = $site->direct_app_url;

            if (!Str::startsWith($directAppURL, 'http')) {
                if ($directAppURL && Storage::exists($directAppURL)) {
                    Storage::disk('public')
                        ->delete($directAppURL);
                }

                $directAppParent = explode(DIRECTORY_SEPARATOR, $directAppURL);
                unset($directAppParent[array_key_last($directAppParent)]);
                $directAppParent = implode(DIRECTORY_SEPARATOR, $directAppParent);

                if ($directAppParent && Storage::exists($directAppParent) && empty(Storage::disk('public')->allFiles($directAppParent))) {
                    Storage::disk('public')->deleteDirectory($directAppParent);
                }
            }

            $site->update($data);

            return response()
                ->json([
                    'success' => true
                ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()
                ->json([
                    'errors' => $e->errors()
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    /**
     * @param string $url
     * @param string $path
     *
     * @return string
     */

    protected function generateFileName($url, $path)
    {
        $filename = Str::random(20);

        // Make sure the filename does not exist, if it does, just regenerate
        while (Storage::disk('public')->exists($path . $filename . '.' . pathinfo($url, PATHINFO_EXTENSION))) {
            $filename = Str::random(20);
        }

        return $filename;
    }
}
