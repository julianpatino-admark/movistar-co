<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TigoCampaignController;

Route::middleware(\App\Http\Middleware\RequireTigoSource::class)->group(function () {
    Route::get('/tigo', [TigoCampaignController::class, 'index'])->name('tigo.index');
    Route::post('/tigo/formulario', [TigoCampaignController::class, 'store'])
        ->middleware('throttle:tigo-leads')->name('tigo.store');
    Route::get('/tigo/gracias', [TigoCampaignController::class, 'thanks'])->name('tigo.thanks');
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
