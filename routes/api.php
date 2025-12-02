<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Auth\RegisterController as AuthRegisterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/login', [LoginController::class, 'apiLogin']);
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/storemusic', [RegisterController::class, 'storeSong']);
Route::get('/listmusic', [RegisterController::class, 'listcanciones']);
Route::get('/getselect/{id}', [RegisterController::class, 'getmusic']);
Route::post('storeear', [RegisterController::class, 'storeear']);
Route::post('storemar', [RegisterController::class, 'storemar']);

// Route::get('lecturas', 'LecturaMedidorController@index')->name('lecturas.index');
// // Route::get('lecturas/create', 'LecturaMedidorController@create')->name('lecturas.create');
// Route::post('lecturas', 'LecturaMedidorController@store')->name('lecturas.store');
// Route::get('lecturas/{lectura}', 'LecturaMedidorController@show')->name('lecturas.show');
// // Route::get('lecturas/{lectura}/edit', 'LecturaMedidorController@edit')->name('lecturas.edit');
// Route::put('lecturas/{lectura}', 'LecturaMedidorController@update')->name('lecturas.update');
// Route::delete('lecturas/{lectura}', 'LecturaMedidorController@destroy')->name('lecturas.destroy');


// Route::get('/socio', 'SocioController@index')->name('socios.index');
// // Route::get('/socios/create', 'SocioController@create')->name('socios.create');
// Route::post('/socio', 'SocioController@store')->name('socios.store');
// Route::get('/socio/{id}', 'SocioController@show')->name('socios.show');
// // Route::get('/socios/{id}/edit', 'SocioController@edit')->name('socios.edit');
// Route::put('/socio/{id}', 'SocioController@update')->name('socios.update');
// Route::delete('/socios/{id}', 'SocioController@destroy')->name('socios.destroy');
