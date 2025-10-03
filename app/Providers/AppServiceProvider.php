<?php

namespace App\Providers;

use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\Paginator;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(UrlGenerator $url): void
    {
        Paginator::useBootstrap();

        if (env('APP_ENV') !== 'local') {
            $url->forceScheme('https');
        }

        Validator::extend('client_mimetypes', function ($attribute, $value, $parameters, $validator) {
            if (! $value instanceof UploadedFile) {
                return false;
            }

            return in_array($value->getClientMimeType(), $parameters);
        });
    }
}
