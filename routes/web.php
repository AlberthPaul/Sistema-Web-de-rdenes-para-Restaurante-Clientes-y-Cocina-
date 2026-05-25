<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlatilloController;
use App\Http\Controllers\OrdenController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::resource('platillos', PlatilloController::class);

    Route::get('/menu', [OrdenController::class, 'menu'])
        ->name('menu');

    Route::post('/orden', [OrdenController::class, 'store'])
        ->name('orden.store');

});
Route::get('/ordenes', [OrdenController::class, 'index'])
    ->name('ordenes.index');

Route::get('/orden/{id}/estado',
    [OrdenController::class, 'cambiarEstado']);

Route::get('/ordenes',
    [OrdenController::class, 'index']);

Route::get('/orden/{id}/estado',
    [OrdenController::class, 'cambiarEstado']);

require __DIR__.'/auth.php';