<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// routes/web.php

// Ruta para buscar las lecturas por mes


//Route::resource('pais', App\Http\Controllers\PaiController::class);
//Route::resource('categoria', App\Http\Controllers\CategoriaController::class);
//Route::resource('ciudad', App\Http\Controllers\CiudadController::class);
//Route::resource('subcategoria', App\Http\Controllers\SubcategoriaController::class);
/*

Route::get('/categoria', [App\Http\Controllers\CategoriaController::class, 'index'])->name('all-categoria');
Route::get('/singlecategoria/{id}', [App\Http\Controllers\CategoriaController::class, 'show'])->name('show-categoria');
Route::post('/storecategoria', "App\Http\Controllers\CategoriaController@store");
//Route::post('/createcategoria', "App\Http\Controllers\CategoriaController@create");
Route::post('categoria/{id}', 'App\Http\Controllers\CategoriaController@update')->name('edit-categoria');
Route::get('categoria/{id}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('delete-categoria');

Route::resource('categoria',App\Http\Controllers\CategoriaController::class);//esta ruta deberia ir a el controlador
//de ciudades pero no puedo repetir dos veses el mismo codigo
Route::get('/ciudad', [App\Http\Controllers\CiudadController::class, 'index'])->name('all-ciudad');
Route::get('/singleciudad/{id}', [App\Http\Controllers\CiudadController::class, 'show'])->name('show-cuidad');
Route::post('/storeciudad', "App\Http\Controllers\CiudadController@store");
//Route::post('/createcategoria', "App\Http\Controllers\CiudadController@create");
Route::post('ciudad/{id}', 'App\Http\Controllers\CiudadController@update')->name('edit-ciudad');
Route::get('ciudad/{id}', [App\Http\Controllers\CiudadController::class, 'destroy'])->name('delete-ciudad');
*/

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rutas de administración protegidas con autenticación
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard')->middleware('role:admin');

    // Rutas para gestión de usuarios (solo admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::get('users-credentials', [App\Http\Controllers\UserController::class, 'credentials'])->name('users.credentials');

        // Incluir rutas de admin adicionales
        Route::resource('visuales', App\Http\Controllers\Admin\VisualesController::class);
        Route::get('graficas', [App\Http\Controllers\Admin\VisualesController::class, 'graficas'])->name('graficas');
    });
});

// Rutas para Supervisor
Route::middleware(['auth', 'role:supervisor|admin'])->prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('/', [App\Http\Controllers\SupervisorController::class, 'dashboard'])->name('dashboard');
    Route::get('/conductores', [App\Http\Controllers\SupervisorController::class, 'conductores'])->name('conductores');
    Route::get('/reportes', [App\Http\Controllers\SupervisorController::class, 'reportes'])->name('reportes');
    Route::get('/vehiculos', [App\Http\Controllers\SupervisorController::class, 'vehiculos'])->name('vehiculos');
    Route::get('/monitoreo', [App\Http\Controllers\SupervisorController::class, 'monitoreo'])->name('monitoreo');
});

// Rutas para Conductor
Route::middleware(['auth', 'role:conductor|supervisor|admin'])->prefix('conductor')->name('conductor.')->group(function () {
    Route::get('/', [App\Http\Controllers\ConductorController::class, 'dashboard'])->name('dashboard');
    Route::get('/vehiculo', [App\Http\Controllers\ConductorController::class, 'vehiculo'])->name('vehiculo');
    Route::get('/ruta', [App\Http\Controllers\ConductorController::class, 'ruta'])->name('ruta');
    Route::get('/perfil', [App\Http\Controllers\ConductorController::class, 'perfil'])->name('perfil');
    Route::get('/visuales', [App\Http\Controllers\ConductorController::class, 'visuales'])->name('visuales');
    Route::get('/graficas', [App\Http\Controllers\ConductorController::class, 'graficas'])->name('graficas');
});

// Rutas para Usuario regular
Route::middleware(['auth', 'role:usuario|conductor|supervisor|admin'])->prefix('usuario')->name('usuario.')->group(function () {
    Route::get('/', function () {
        return view('usuario.dashboard');
    })->name('dashboard');
});

// Ruta alternativa para /admin sin prefix
Route::middleware(['auth'])->get('/admin', function () {
    $user = auth()->user();

    // Redirigir según el rol del usuario
    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'supervisor':
            return redirect()->route('supervisor.dashboard');
        case 'conductor':
            return redirect()->route('conductor.dashboard');
        default:
            return redirect()->route('usuario.dashboard');
    }
});

// Middleware para redirigir después del login según el rol
Route::middleware(['auth'])->get('/home', function () {
    $user = auth()->user();

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'supervisor':
            return redirect()->route('supervisor.dashboard');
        case 'conductor':
            return redirect()->route('conductor.dashboard');
        default:
            return redirect()->route('usuario.dashboard');
    }
})->name('home');
