<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Pages;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;
use OpenApi\Attributes as OA;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

    #[OA\Post(
        path: "/login",
        summary: "User login with email/password, SMS 2FA, Telegram or token",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                oneOf: [
                    new OA\Schema( // swagger login_type (email or phone)
                        required: ["login_type"],
                        properties: [
                            new OA\Property(property: "login_type", type: "string", enum: ["swagger"], example: "swagger"),
                            new OA\Property(property: "email", type: "string", nullable: true, example: "user@example.com"),
                            new OA\Property(property: "phone", type: "string", nullable: true, example: "+380931234567"),
                        ],
                    ),
                    new OA\Schema( // email + password
                        required: ["email", "password"],
                        properties: [
                            new OA\Property(property: "email", type: "string", example: "user@example.com"),
                            new OA\Property(property: "password", type: "string", example: "password123"),
                        ],
                    ),
                    new OA\Schema( // sms login
                        required: ["login_type", "phone", "two_factor_code"],
                        properties: [
                            new OA\Property(property: "login_type", type: "string", enum: ["sms"], example: "sms"),
                            new OA\Property(property: "phone", type: "string", example: "+380931234567"),
                            new OA\Property(property: "two_factor_code", type: "string", example: "1234"),
                        ],
                    ),
                    new OA\Schema( // telegram login
                        required: ["login_type", "id", "hash", "auth_date"],
                        properties: [
                            new OA\Property(property: "login_type", type: "string", enum: ["tg"], example: "tg"),
                            new OA\Property(property: "id", type: "integer", example: 123456789),
                            new OA\Property(property: "first_name", type: "string", nullable: true, example: "John"),
                            new OA\Property(property: "last_name", type: "string", nullable: true, example: "Doe"),
                            new OA\Property(property: "username", type: "string", nullable: true, example: "johndoe"),
                            new OA\Property(property: "photo_url", type: "string", nullable: true, example: "http://telegram.org/photo.jpg"),
                            new OA\Property(property: "auth_date", type: "integer", example: 1651234567),
                            new OA\Property(property: "hash", type: "string", example: "abcdef1234567890"),
                        ],
                    ),
                    new OA\Schema( // token based login
                        required: ["token"],
                        properties: [
                            new OA\Property(property: "token", type: "string", example: "personal-access-token-string"),
                        ],
                    ),
                ],
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Successful login",
                content: new OA\JsonContent(
                    oneOf: [
                        new OA\Schema( // For Telegram user found
                            properties: [
                                new OA\Property(property: "login_token", type: "string", example: "tokenstring12345"),
                            ],
                        ),
                        new OA\Schema( // For Telegram user not found
                            properties: [
                                new OA\Property(property: "chatId", type: "integer", example: 123456789),
                            ],
                        ),
                        new OA\Schema( // For email/sms login, redirects not described in JSON, so just success message
                            properties: [
                                new OA\Property(property: "message", type: "string", example: "Success"),
                            ],
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Validation errors",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "errors", type: "object", example: ["email" => ["The email field is required."]]),
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Unauthorized",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Invalid credentials"),
                    ]
                )
            ),
        ],
    )]
    public function store(LoginRequest $request, $token = null)
    {
        //dd($request->has('email') && $request->has('password'), $request->has('login_type') && (($request->has('phone') && $request->has('two_factor_code')) || $request->has('id')), );
        if ($request->has('email') && $request->has('password')) {
            $request->authenticate();

            $request->session()->regenerate();

            return redirect()->intended(RouteServiceProvider::HOME);
        } elseif ($request->has('login_type') && (($request->has('phone') && $request->has('two_factor_code')) || $request->has('id'))) {
            $allowLogin = false;

            if ($request->login_type === 'sms' && $request->has('phone') && $request->has('two_factor_code')) {
                $phone = preg_replace('/[^\d\+]/', '', $request->phone);
                $user = User::where([
                    'phone' => $phone,
                ])
                    ->firstOrCreate();

                if (!$user) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([
                            'user' => __('Please enter a valid phone number'),
                        ]);
                }

                //if (Hash::check($request->two_factor_code, $user->two_factor_code) && $user->two_factor_expires_at >= date('Y-m-d H:i:s')) {
                if (Hash::check($request->two_factor_code, $user->two_factor_code)) {
                    $allowLogin = true;
                } else {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([
                            'two_factor_code' => __('auth.password'),
                        ]);
                }
            } elseif ($request->login_type === 'tg' && $request->has('id')) {
                $authData = $request->only([
                    'id',
                    'first_name',
                    'last_name',
                    'username',
                    'photo_url',
                    'auth_date',
                    'hash'
                ]);

                $check_hash = $authData['hash'];
                unset($authData['hash']);

                $data_check_arr = [];

                foreach ($authData as $key => $value) {
                    $data_check_arr[] = $key . '=' . $value;
                }

                sort($data_check_arr);

                $data_check_string = implode("\n", $data_check_arr);
                $secret_key = hash('sha256', env('TELEGRAM_AUTH_BOT_TOKEN'), true);
                $hash = hash_hmac('sha256', $data_check_string, $secret_key);

                if (strcmp($hash, $check_hash) !== 0) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([
                            'wrongData' => __("You've got an incorrect data from Telegram!"),
                        ]);
                }

                if ((time() - $authData['auth_date']) > 86400) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([
                            'expiredData' => __("You've got an expired data from Telegram!"),
                        ]);
                }

                $user = User::where([
                    'tg_id' => $request->id,
                ])
                    ->first();

                if ($user) {
                    $tokenName = 'login_token';
                    $token = $user->createToken($tokenName)->plainTextToken;

                    return response()->json(['login_token' => $token]);
                } else {
                    return response()->json(['chatId' => $request->id]);
                }
            }
        } elseif ($request->login_type === 'swagger' && ($request->has('email') || $request->has('phone'))) {
            $user = User::where(function ($query) use ($request) {
                $query
                    ->where([
                        'email' => $request->email,
                    ])
                    ->orWhere([
                        'phone' => $request->phone,
                    ]);
            })
                ->first();

            if ($user) {
                $tokenName = 'login_token';
                $token = $user->createToken($tokenName)->plainTextToken;

                return response()->json(['login_token' => $token]);
            } else {
                return response()->json(['message' => 'Wrong credentials provided'], 401);
            }
        } elseif ($token) {
            $personalToken = PersonalAccessToken::findToken($token);

            if ($personalToken) {
                $user = $personalToken->tokenable;

                // Назначаем пользователя для запроса
                $request->setUserResolver(fn() => $user);

                // Назначаем текущий токен пользователю
                $user->withAccessToken($personalToken);

                $allowLogin = true;
            }
        }

        if ($allowLogin === true) {
            $request->session()->regenerate();

            Auth::login($user);

            if ($request->has('tariff_id')) {
                return redirect()->intended(route('profile.process-tariff', [
                    'tariffId' => $request->tariff_id,
                ]));
            } else {
                return redirect()->intended(route('profile.projects'));
            }
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $refererPath = parse_url($request->server('HTTP_REFERER'), PHP_URL_PATH);
        $refererComparePath = ltrim($refererPath, '/');

        if (!$refererComparePath) {
            $refererComparePath = 'landing';
        }

        if (
            Pages::where([
                'id_name' => $refererComparePath,
                'enabled' => 1
            ])
                ->count()
        ) {
            return redirect($refererPath);
        } else {
            return redirect('/');
        }

    }
}
