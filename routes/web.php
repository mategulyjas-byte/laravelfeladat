<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ForgottPassController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\NewPassController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SituationController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\LangMiddleware;
use App\Http\Middleware\OnlyGuestMiddleware;
use App\Http\Middleware\OnlyUserMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/{lang}', [LangController::class, 'langController'])->where('lang', 'hu|en');
Route::middleware(LangMiddleware::class)->group(function () {

    Route::resource('/', WelcomeController::class);
    Route::resource('/about', AboutController::class);
    Route::resource('/situation', SituationController::class);
    Route::resource('/contact', ContactController::class);

    Route::middleware(OnlyGuestMiddleware::class)->group(function () {
        Route::get('/register/verify/{email_verified_token}', [RegisterController::class, ('emailValidate')]);
        Route::resource('/register', RegisterController::class);

        Route::resource('/login', LoginController::class);

        Route::get('/forgottpass/verify/{password_token}', [ForgottPassController::class, ('forgottPassVerified')]);
        Route::resource('/forgottpass', ForgottPassController::class);
    });

    Route::middleware(OnlyUserMiddleware::class)->group(function () {

        Route::resource('/profile', ProfileController::class);

        Route::get('/logout', [LogoutController::class,  'logout']);

        Route::resource('/newpass', NewPassController::class);

    });

    Route::fallback(function () {return redirect()->to('/');});

});
