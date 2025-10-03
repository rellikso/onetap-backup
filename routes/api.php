<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/getlogs', 'ApiController@getLogs')
    ->name('getlogs');

Route::post('/getsiteinfo', 'ApiController@getSiteInfo')
    ->name('getsiteinfo');

Route::post('/addsite', 'ApiController@addSite')
    ->name('addsite');

Route::post('/deletesite', 'ApiController@deleteSite')
    ->name('deletesite');

Route::post('/setsiteexpirationdate', 'ApiController@setSiteExpirationDate')
    ->name('setsiteexpirationdate');

Route::post('/uploadsitefromfile', 'ApiController@uploadSiteFromFile')
    ->name('uploadsitefromfile');

Route::get('/checkdomain/{domain}', 'ApiController@domainCheck')
    ->name('checkdomain');

Route::post('/checklogin', 'ApiController@checkLogin')
    ->name('checklogin');

Route::post('/serviceurl', 'PaymentController@serviceURL')
    ->name('serviceurl');

Route::post('/nofreeservers', 'ApiController@notifyNoFreeServers')
    ->name('nofreeservers');

Route::post('/togglelike', 'ApiController@toggleLike')
    ->name('togglelike');

Route::post('/storeaiarticle', 'ApiController@storeAIArticle')
    ->name('storeaiarticle');

Route::post('/setclientparams', 'ApiController@setClientParams')
    ->name('setclientparams');
