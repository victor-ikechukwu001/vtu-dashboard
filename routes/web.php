<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AirtimeController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\ElectricityController;
use App\Http\Controllers\CableController;
use App\http\controllers\WalletController;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('airtimes', AirtimeController::class);
    Route::resource('data', DataController::class);
    Route::resource('electricities', ElectricityController::class);
    Route::resource('cables', CableController::class);
});

Route::get('/test-cable', fn() => dd(VTPass::variations(['serviceID'=>'dstv'])));

Route::middleware('auth')->group(function () {
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/fund/manual', [WalletController::class, 'fund'])->name('wallet.fund');
    Route::post('/wallet/fund/paystack', [WalletController::class, 'fundWithPaystack'])->name('wallet.fund.paystack');
    Route::get('/wallet/callback', [WalletController::class, 'handleCallback'])->name('wallet.callback');
});



Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');


