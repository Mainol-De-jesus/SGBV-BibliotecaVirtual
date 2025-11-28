<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\TipoRecursoController;
use App\Http\Controllers\RecursoController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin', [App\Http\Controllers\AdminController::class,'index'])->name('index')->middleware('auth');

Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class,'index'])->name('admin.ajustes.index')->middleware('auth');

Route::put('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'update'])
    ->name('ajustes.update')->middleware('auth');

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLogin'])->name('login');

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

