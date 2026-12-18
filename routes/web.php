<?php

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

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('index');
Route::get('/wood', [\App\Http\Controllers\HomeController::class, 'wood'])->name('wood');
Route::get('/otdelka', [\App\Http\Controllers\HomeController::class, 'otdelka'])->name('otdelka');

Route::get('/fire', [\App\Http\Controllers\HomeController::class, 'fire'])->name('fire');
Route::get('/fire/{id}', [\App\Http\Controllers\HomeController::class, 'fireItem'])->name('fire.item');

Route::get('/spiral', [\App\Http\Controllers\HomeController::class, 'spiral'])->name('spiral');
Route::get('/floating', [\App\Http\Controllers\HomeController::class, 'floating'])->name('floating');
Route::get('/mezzaninearea', [\App\Http\Controllers\HomeController::class, 'mezzaninearea'])->name('mezzaninearea');
Route::get('/perila', [\App\Http\Controllers\HomeController::class, 'perila'])->name('perila');
Route::get('/perila/{id}', [\App\Http\Controllers\HomeController::class, 'perilaItem'])
    ->whereNumber('id')
    ->name('perila.item');

Route::get('/otkat', [\App\Http\Controllers\HomeController::class, 'otkat'])->name('otkat');
Route::get('/fence', [\App\Http\Controllers\HomeController::class, 'fence'])->name('fence');
Route::get('/thanks', [\App\Http\Controllers\HomeController::class, 'thanks'])->name('thanks');


Route::post('/send', [\App\Http\Controllers\HomeController::class, 'sendMail'])
    ->middleware('throttle:30,1')
    ->name('send');

Route::get('/amo_install', \App\Http\Controllers\AmoCrmInstallController::class)->name('amocrm.install');


Route::get('/user_agreement', [\App\Http\Controllers\HomeController::class, 'user_agreement'])->name('user_agreement');
