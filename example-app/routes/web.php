<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StarshipsController;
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
Route::get('/test', function(){
    \Artisan::call('migrate');
});

// STARSHIPS ROUTE

Route::get('/starships',  [StarshipsController::class, "index"]);









Route::get('/', function () {
    return view('main');
});

Route::get('/companies', function(){
    return view('companies.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
