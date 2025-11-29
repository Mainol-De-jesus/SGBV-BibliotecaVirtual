<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\TipoRecursoController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\WishlistController;

// Página principal pública
Route::get('/', [WebController::class, 'home'])->name('home');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin', [App\Http\Controllers\AdminController::class,'index'])->name('index')->middleware('auth');

Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class,'index'])->name('admin.ajustes.index')->middleware('auth');

Route::put('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'update'])
    ->name('ajustes.update')->middleware('auth');

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLogin'])->name('login');

Route::post('/reservar/{id}', [App\Http\Controllers\ReservaController::class, 'reservar'])
    ->name('reservar')
    ->middleware('auth');

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', function () {
            return view('admin.index');
        })->name('dashboard');

        Route::resource('autores', AutorController::class);
         Route::resource('editoriales', EditorialController::class)
             ->parameters(['editoriales' => 'editorial']);
         Route::resource('tipos_recursos', TipoRecursoController::class)
            ->parameters(['tipos_recursos' => 'tipo']);
        Route::resource('recursos', RecursoController::class);
    });

    Route::middleware('auth')->group(function () {

    // RESERVAS
    Route::post('/reservar/{id}', [ReservaController::class, 'reservar'])
        ->name('reservar');

    // AÑADIR AL CARRITO
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])
        ->name('carrito.agregar');

    // LISTA DE DESEOS
    Route::post('/wishlist/agregar/{id}', [WishlistController::class, 'agregar'])
        ->name('wishlist.agregar');
});

