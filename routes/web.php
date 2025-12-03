<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
Route::post('fake-partner', function (Request $request) {
    $mode = $request->query('mode', 'ok');
    if ($mode == 'empty') {
        return response('', 204);
    }
    if ($mode == 'dup') {
        return response()->json([
            'result' => [
                'status' => 'duplicate'
            ]
        ]);
    }
    //   default ok
    return response()->json([
        'result' => [
            'status' => 'accepted',
            'token' => 'abc-123-XYZ'
        ]
    ]);

});
