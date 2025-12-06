<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FileUploadController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', 'HomeController@index')->name('home');

    Route::get('/upload', [FileUploadController::class, 'showForm'])
        ->name('upload.form');

    Route::post('/upload', [FileUploadController::class, 'handleUpload'])
        ->name('upload.handle');
});
