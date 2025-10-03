<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InputAlign
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();
        if (array_key_exists('phone', $input)) {
            $input['phone'] = preg_replace('#[^\+\d]#iu', '', $input['phone']);
            $request->replace($input);
        }

        return $next($request);
    }
}
