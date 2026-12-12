<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

// 1. Rute utama: diarahkan ke HelloController@index -> view('hello')
Route::get('/', [HelloController::class, 'index'])->name('home');

// 2. Rute tentang: diarahkan ke HelloController@about -> view('about')
Route::get('/about', [HelloController::class, 'about'])->name('about');

// 3. Rute berparameter opsional & query string: diarahkan ke HelloController@greet -> view('greet')
Route::get('/sapa/{nama?}', [HelloController::class, 'greet'])->name('greet');

// 4. Rute teks langsung menggunakan Route Closure tanpa Controller dan tanpa View
Route::get('/hello-text', function () {
    return response('Hello World langsung dari Route Closure (tanpa file View).', 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('hello.text');
