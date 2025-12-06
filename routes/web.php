<?php

use App\Http\Controllers\AjusteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AutorController;
use App\Http\Controllers\EditorialController;
use App\Http\Controllers\TipoRecursoController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EstudiantesController;
use App\Http\Controllers\DocentesController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\HistorialPrestamosUsersController;


// ============================
//  PÚBLICO
// ============================

// Home principal (solo una)
Route::get('/', [HomeController::class, 'home'])->name('home');



// ============================
//  LOGIN / REGISTRO PERSONALIZADO
// ============================

Auth::routes();

// Registrar usuario personalizado
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.post');


// ============================
//  DASHBOARD
// ============================
Route::get('/home', [HomeController::class, 'home'])->name('dashboard');

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');




// ============================
//  RESERVAR (solo una)
// ============================
Route::post('/reservar/{id}', [ReservaController::class, 'reservar'])
    ->name('reservar')
    ->middleware('auth');

    Route::get('/admin/reservas', [ReservaController::class, 'index'])
    ->name('admin.reservas.index');

Route::post('/admin/reservas/{id}/prestamo', [ReservaController::class, 'crearPrestamo'])
    ->name('admin.reservas.prestamo');


    Route::get('/mis-prestamos', [HistorialPrestamosUsersController::class, 'index'])
    ->middleware('auth')
    ->name('historial.index');



// ============================
//  ADMIN
// ============================
Route::middleware('auth',  'role:Administrador')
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
        Route::resource('estudiantes', EstudiantesController::class);

        // RUTA FALTANTE
        Route::resource('docentes', DocentesController::class);

        // Gestión de roles
        Route::get('admin/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('admin/roles/crear', [RoleController::class, 'create'])->name('roles.create');
        Route::post('admin/roles', [RoleController::class, 'store'])->name('roles.store');

        // Asignar roles a usuarios
        Route::get('admin/usuarios/roles', [UserRoleController::class, 'index'])->name('users.roles');
        Route::post('admin/usuarios/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');
    });

    // ============================
//  Ajustes
// ============================

    Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class,'index'])->name('admin.ajustes.index')->middleware('auth'); 
    Route::put('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'update']) ->name('ajustes.update')->middleware('auth');


// ============================
//  CARRITO + WISHLIST
// ============================

Route::middleware('auth')->group(function () {

    // Carrito
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/reservar/{id}', [CarritoController::class, 'reservarUno'])->name('carrito.reservar.uno');
    Route::post('/carrito/reservar-todos', [CarritoController::class, 'reservarTodos'])->name('carrito.reservar.todos');

    // Wishlist
    Route::post('/wishlist/agregar/{id}', [WishlistController::class, 'agregar'])->name('wishlist.agregar');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/reservar/{id}', [WishlistController::class, 'reservarUno'])->name('wishlist.reservar.uno');
    Route::post('/wishlist/reservar-todos', [WishlistController::class, 'reservarTodos'])->name('wishlist.reservar.todos');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

});



