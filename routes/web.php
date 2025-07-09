<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\UserController;

Route::get('/', [QuestionnaireController::class, 'index'])->name('questionnaire.index');

Route::get('/questionnaire/create', [QuestionnaireController::class, 'create'])->middleware('auth')->name('questionnaire.create');


Route::post('/logout', [UserController::class, 'logout'])->name('logout');





Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
