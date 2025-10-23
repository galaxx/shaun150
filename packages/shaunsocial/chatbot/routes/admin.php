<?php

use Illuminate\Support\Facades\Route;
use Packages\ShaunSocial\Chatbot\Http\Controllers\Admin\ChatbotController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/

Route::group(['prefix' => env('APP_ADMIN_PREFIX', 'admin'), 'as' => 'admin.', 'middleware' => ['web', 'is.admin']], function () {
    Route::get('/chatbots', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::get('/chatbots/edit/{id}', [ChatbotController::class, 'edit'])->name('chatbot.edit');
    Route::post('/chatbots/store', [ChatbotController::class, 'store'])->name('chatbot.store');
});
