<?php
declare(strict_types=1);

use coarnotify\factory\COARNotifyFactory;
use coarnotify\patterns\request_endorsement\RequestEndorsement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// API endpoint for COAR Notify requests for review
Route::get('/notify/request-review', function(Request $request) {
    $content = json_decode($request->getContent(), true);
    $notification = COARNotifyFactory::getByObject($content);
    if (assert($notification instanceof RequestEndorsement)) {
        return response("{ 'message': 'Request received'}", 200)
            ->header('Content-Type', 'text/json');
    } else {
        return response("{ 'message': 'This is not a request'}", 400)
            ->header('Content-Type', 'text/json');
    }
});

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
