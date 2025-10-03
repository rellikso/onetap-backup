<?php

use App\Http\Middleware\VerifyCsrfToken;
use TCG\Voyager\Events\RoutingAdmin;
use TCG\Voyager\Facades\Voyager;
use Illuminate\Support\Facades\Route;
use Telegram\Bot\Api;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::post('preorder-create', 'LandingController@createPreorder')
    ->name('preorder.create');

Route::post('partnership-request', 'LandingController@createPartnershipRequest')
    ->name('partnership.request');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['sanctum.custom', 'auth'])->group(function () {
    Route::group(['prefix' => 'profile'], function () {
        Route::get('profile/projects/{locale?}', 'ProfileController@profileProjects')
            ->name('profile.projects');
    });

    Route::post('/api/getorderinfo', 'ApiController@getOrderInfo')
        ->name('getorderinfo');

    Route::post('/api/withdrawal', 'ApiController@addWithdrawal')
        ->name('withdrawal');
});

Route::middleware('auth')->group(function () {
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/settings/{locale?}', 'ProfileController@edit')
            ->name('profile.settings');

        Route::patch('/settings', 'ProfileController@update')
            ->name('profile.update');

        Route::get('/', function () {
            return redirect()->route('profile.projects');
        });

        Route::delete('/', 'ProfileController@destroy')
            ->name('profile.destroy');

        Route::get('/payment/{locale?}', 'ProfileController@profilePayments')
            ->name('profile.payment');

        Route::post('/addcard', 'ProfileController@addCard')
            ->name('profile.addcard');

        Route::get('/promotion/{locale?}', 'ProfileController@profilePromotions')
            ->name('profile.promotion');

        Route::get('/services/{locale?}', 'ProfileController@profileServices')
            ->name('profile.services');

        Route::get('/support/{locale?}', 'ProfileController@profileSupport')
            ->name('profile.support');

        Route::get('/videos/{locale?}', 'ProfileController@profileVideos')
            ->name('profile.videos');

        Route::get('/referral/{locale?}', 'ProfileController@profileReferral')
            ->name('profile.referral');

        Route::match(['get', 'post'], '/create/{locale?}', 'ProfileController@profileCreateProject')
            ->name('profile.create');

        Route::get('/extend/{id}', 'ProfileController@profileExtendProject')
            ->name('profile.extend');

        Route::get('/thankyou/{userId}/{uniqId}', 'ProfileController@profileThankYou')
            ->name('thankyou');
    });

    Route::post('/payment', 'PaymentController@processPayment')
        ->name('payment');

    Route::post('/setcardmain', 'ProfileController@setCardMain')
        ->name('setcardmain');

    Route::post('/deletecard', 'ProfileController@deleteCard')
        ->name('deletecard');

    Route::view('/process3ds', 'profile.process3ds')
        ->name('process3ds');

    Route::get('/process-tariff/{tariffId}', 'ProfileController@processTariff')
        ->name('profile.process-tariff');

    Route::post('/temp3dsresponse', 'PaymentController@getTemp3DSResponse')
        ->name('temp3dsresponse');
});

Route::post('/profile/thankyou', 'ProfileController@profileThankYouFromAPI')
    ->name('thankyou.fromapi');

require __DIR__ . '/auth.php';

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();

    Route::match(['get', 'post'], 'telegram-broadcast', 'Voyager\TelegramBroadcastController@handle')
        ->name('voyager.telegram-broadcast');
});

Route::group(['prefix' => 'blog'], function () {
    Route::get('/articles/{slug}/{locale?}', 'FleasController@article')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.article');

    Route::group(['prefix' => 'categories'], function () {
        Route::get('/{categorySlug}/period/{period}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.period.perpage.page');

        Route::get('/{categorySlug}/period/{period}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.period.page');

        Route::get('/{categorySlug}/period/{period}/perpage/{perPage}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.period.perpage');

        Route::get('/{categorySlug}/period/{period}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.period');

        Route::get('/{categorySlug}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.perpage.page');

        Route::get('/{categorySlug}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.page');

        Route::get('/{categorySlug}/perpage/{perPage}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category.perpage');

        Route::get('/{categorySlug}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.category');
    });

    Route::group(['prefix' => 'authors'], function () {
        Route::get('/{authorSlug}/categories/{categorySlug}/period/{period}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.period.perpage.page');

        Route::get('/{authorSlug}/categories/{categorySlug}/period/{period}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.period.page');

        Route::get('/{authorSlug}/categories/{categorySlug}/period/{period}/perpage/{perPage}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.period.perpage');

        Route::get('/{authorSlug}/categories/{categorySlug}/period/{period}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.period');

        Route::get('/{authorSlug}/period/{period}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.period.perpage.page');

        Route::get('/{authorSlug}/period/{period}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.period.page');

        Route::get('/{authorSlug}/period/{period}/perpage/{perPage}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.period.perpage');

        Route::get('/{authorSlug}/period/{period}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.period');

        Route::get('/{authorSlug}/categories/{categorySlug}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.perpage.page');

        Route::get('/{authorSlug}/categories/{categorySlug}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.page');

        Route::get('/{authorSlug}/categories/{categorySlug}/perpage/{perPage}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category.perpage');

        Route::get('/{authorSlug}/categories/{categorySlug}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.category');

        Route::get('/{authorSlug}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.perpage.page');

        Route::get('/{authorSlug}/page/{page}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.page');

        Route::get('/{authorSlug}/perpage/{perPage}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author.perpage');

        Route::get('/{authorSlug}/{locale?}', 'FleasController@index')
            ->whereIn('locale', ['uk', 'en', 'ru'])
            ->name('blog.author');
    });

    Route::get('/period/{period}/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.period.perpage.page');

    Route::get('/period/{period}/perpage/{perPage}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.period.perpage');

    Route::get('/period/{period}/page/{page}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.period.page');

    Route::get('/period/{period}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.period');

    Route::get('/perpage/{perPage}/page/{page}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.perpage.page');

    Route::get('/perpage/{perPage}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.perpage');

    Route::get('/page/{page}/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog.page');

    Route::post('/filter', 'FleasController@filter')
        ->name('blog.filter');

    Route::post('/comment/{id}', 'FleasController@postComment')
        ->name('blog.comment');

    Route::get('/{locale?}', 'FleasController@index')
        ->whereIn('locale', ['uk', 'en', 'ru'])
        ->name('blog');
});

Route::post('/telegram/webhook', 'TelegramWebhookController@handle')
    ->name('telegram.webhook');

Route::get('/set-telegram-webhook', function () {
    $telegram = new Api(env('TELEGRAM_AUTH_BOT_TOKEN'));

    $url = route('telegram.webhook'); // автоматически подставит HTTPS URL

    $response = $telegram->setWebhook(['url' => $url]);

    dd($response);
});

Route::get('/{page?}/{refcode?}/{locale?}', 'LandingController@index')
    ->whereIn('locale', ['uk', 'en', 'ru'])
    ->name('landing');