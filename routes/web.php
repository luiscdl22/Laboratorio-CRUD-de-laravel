<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
// Importamos el controlador de productos para que la ruta pueda encontrarlo
use App\Http\Controllers\ProductController;

// Ruta principal que muestra la página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (login, registro, etc.) generadas automáticamente
Auth::routes();

// Ruta de la página de inicio para usuarios logueados
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Definimos el conjunto de rutas para el CRUD de productos
// Esto crea automáticamente todas las URLs necesarias (crear, editar, listar, borrar)
Route::resource('products', ProductController::class);
