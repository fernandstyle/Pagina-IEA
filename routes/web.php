<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\PredioController;
use App\Http\Controllers\EdificioController;
use App\Http\Controllers\PisoController;
use App\Http\Controllers\AmbienteController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\PDFController;

use Spatie\Permission\Contracts\Role;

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

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth']], function(){
    Route::resource('roles', RolController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('equipos', EquipoController::class);
    Route::resource('predios', PredioController::class);
    Route::resource('edificios', EdificioController::class);
    Route::resource('pisos', PisoController::class);
    Route::resource('ambientes', AmbienteController::class);
    Route::resource('ubicacion', UbicacionController::class);
    Route::resource('prestamos', PrestamoController::class);
    Route::resource('busquedas', BusquedaController::class);
    
    Route::get('/generar-pdf', [PDFController::class, 'generarPDF'])->name('generar.pdf')->middleware('permission:ver-equipo');

    
    Route::get('verificar_prestamos', [PrestamoController::class, 'verificarPrestamos'])
    ->name('verificar_prestamos')
    ->middleware('permission:ver-prestamo');

    Route::get('historial', [PrestamoController::class, 'historial'])
    ->name('prestamos.historial')
    ->middleware('permission:ver-prestamo');

    Route::get('pendientes_devolucion', [PrestamoController::class, 'pendientesDevolucion'])
    ->name('prestamos.pendientes_devolucion')
    ->middleware('permission:ver-prestamo');

    
    Route::post('prestamos/{prestamo}/aprobar', [PrestamoController::class, 'aprobar'])->name('prestamos.aprobar');
    Route::post('prestamos/{prestamo}/rechazar', [PrestamoController::class, 'rechazar'])->name('prestamos.rechazar');
    Route::put('prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])->name('prestamos.devolver');

    Route::delete('equipos/{equipo}/imagenes/{imagen}', [EquipoController::class, 'eliminarImagen'])->name('equipos.eliminarImagen');

    Route::get('/predios/{id}/edit', [PredioController::class, 'edit'])->name('predios.edit');
    Route::get('/edificios/{id}/edit', [EdificioController::class, 'edit'])->name('edificios.edit');
    Route::get('/pisos/{id}/edit', [PisoController::class, 'edit'])->name('pisos.edit');
    Route::get('/ambientes/{id}/edit', [AmbienteController::class, 'edit'])->name('ambientes.edit');

    // Ruta para mostrar el formulario de migración
    Route::get('/ambientes/{id}/migrar', [AmbienteController::class, 'migrar'])->name('ambientes.migrar');

    // Ruta para procesar la migración
    Route::post('/ambientes/{id}/migrar', [AmbienteController::class, 'procesarMigracion'])->name('ambientes.procesarMigracion');

    // Ruta para mostrar el formulario de migración
    Route::get('ambientes/{id}/migrar', [AmbienteController::class, 'migrar'])->name('ambientes.migrar');

    // Ruta para guardar la migración
    Route::post('ambientes/{id}/migrar', [AmbienteController::class, 'migrarStore'])->name('ambientes.migrar.store');

    // obtener ubicaciones para modificacr ubicacion de equipos 
    Route::get('/obtener-edificios/{predio_id}', [AmbienteController::class, 'obtenerEdificios']);
    Route::get('/obtener-pisos/{edificio_id}', [AmbienteController::class, 'obtenerPisos']);
    Route::get('/obtener-ambientes/{piso_id}', [AmbienteController::class, 'obtenerAmbientes']);


    Route::get('/buscar-docente', [EquipoController::class, 'buscarDocente'])->name('buscar.docente');
});