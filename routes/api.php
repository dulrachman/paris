<?php

use App\Http\Controllers\Relay\BatamFastRelayController;
use App\Http\Controllers\Relay\PpobRelayController;
use App\Http\Controllers\Relay\PulsaRelayController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Transaction\MidtransController;
use App\Http\Controllers\Relay\TiketKeretaRelayController;
use App\Http\Controllers\Relay\TiketPesawatRelayController;
use App\Http\Controllers\Relay\TopUpRelayController;
use App\Http\Controllers\Transaction\DanaController;

Route::post('/midtrans-callback', [MidtransController::class, 'callback']);

Route::post('/kereta-api/relay', [TiketKeretaRelayController::class, 'getDataKereta']);
Route::post('/pesawat/relay', [TiketPesawatRelayController::class, 'getDataPesawat']);
Route::post('/pesawat/relay/lokal', [TiketPesawatRelayController::class, 'getDataPesawatLokal']);
Route::post('/ppob/relay', [PpobRelayController::class, 'getDataPpob']);

Route::post('/dana-notify-callback', [DanaController::class, 'notify']);

Route::get('/batam-fast/relay-get', [BatamFastRelayController::class, 'relayGet']);
Route::post('/batam-fast/relay-post', [BatamFastRelayController::class, 'relayPost']);
Route::get('/get-bearer-token/relay', [BatamFastRelayController::class, 'getBearerToken']);
Route::post('/top-up/relay-top-up', [TopUpRelayController::class, 'relay']);
Route::post('/pulsa/relay', [PulsaRelayController::class, 'relay']);
