<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class SanctumCustomMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->route()?->middleware() && in_array('sanctum.custom', $request->route()->middleware())) {
            $user = $request->user();

            if (!$user) {
                $token = $request->token;

                if ($token) {
                    $personalToken = PersonalAccessToken::findToken($token);

                    if ($personalToken) {
                        $user = $personalToken->tokenable;

                        // Назначаем пользователя для запроса
                        $request->setUserResolver(fn() => $user);

                        // Назначаем текущий токен пользователю
                        $user->withAccessToken($personalToken);
                        Auth::guard('web')->login($user);
                    }
                }
            }
        }

        return $next($request);
    }
}
