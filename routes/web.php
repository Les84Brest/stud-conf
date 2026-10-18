<?php

use App\Http\Controllers\Api\PresentationController;
use Illuminate\Support\Facades\Route;

Route::get('/presentations/{presentation}/download', [PresentationController::class, 'download'])
    ->name('presentations.download');

Route::get('/', function () {
    return view('app');
});

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
