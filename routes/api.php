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

// Webhook público de Wompi (validado internamente por firma de eventos, no por sesión).
Route::post('/webhooks/wompi', [\App\Http\Controllers\Pagos\PagoController::class, 'webhookWompi'])
    ->name('webhooks.wompi');
