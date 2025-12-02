<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\HomeController;
// use App\Http\Controllers\Admin\LecturaMedidorController;
Route::get('',[HomeController::class,'index']);

/*Route::get('/home', [App\Http\Controllers\Admin\HomeController::class, 'index'])->name('home');

Route::resource('pais', App\Http\Controllers\Admin\PaiController::class);
Route::resource('categoria', App\Http\Controllers\Admin\CategoriaController::class);
Route::resource('ciudad', App\Http\Controllers\Admin\CiudadController::class);
Route::resource('subcategoria', App\Http\Controllers\Admin\SubcategoriaController::class);
*/


Route::resource('pais', App\Http\Controllers\PaiController::class);
Route::resource('categoria', App\Http\Controllers\CategoriaController::class);
Route::resource('ciudad', App\Http\Controllers\CiudadController::class);
Route::resource('subcategoria', App\Http\Controllers\SubcategoriaController::class);
Route::resource('usuario', App\Http\Controllers\UsuarioController::class);
Route::resource('visuales', App\Http\Controllers\Admin\VisualesController::class);
Route::resource('orales', App\Http\Controllers\Admin\OralesController::class);
Route::resource('roles', App\Http\Controllers\Admin\RolesController::class);
Route::resource('permisos', \App\Http\Controllers\Admin\PermissionsController::class);
Route::get('graficas', [App\Http\Controllers\Admin\VisualesController::class, 'graficas'])->name('graficas');



