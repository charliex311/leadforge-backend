<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::group(['prefix' => 'auth', 'middleware' => 'guest'], function () {
    Route::post('signup', [AuthController::class, 'signup']);
});

Route::group(['middleware' => 'auth:api'], function () {
    Route::resource('countries', CountryController::class);
    Route::resource('companies', CompanyController::class);

    Route::group(['prefix' => 'assistant'], function(){
        Route::post('company/{company_id}', [AssistantController::class, 'companyConversation']);
        Route::get('conversation/{company_id}/status/{message_id}', [AssistantController::class, 'companyConversationStatus']);
    });
});
