<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\CorreoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController; // <-- Importamos el nuevo controlador
use Illuminate\Support\Facades\Auth; // <-- Importamos Auth para el dashboard

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS DE AUTENTICACIÓN ---

// Grupo para invitados (usuarios no logueados)
// routes/web.php

Route::middleware('guest')->group(function () {

    // Muestra el formulario
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    // Procesa el formulario
    Route::post('/', [LoginController::class, 'login']); // <-- Este fue el cambio

    // Registro
    Route::get('/registro', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/registro', [RegisterController::class, 'register']);

});


// --- RUTAS PROTEGIDAS ---

// Grupo para usuarios autenticados
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard'); // <-- ¡Este es el cambio!
    })->name('dashboard');

    // --- NUEVAS RUTAS PARA CORREO ---

    // Ruta para MOSTRAR el formulario de envío
    Route::get('/enviar-correo', [CorreoController::class, 'showMailForm'])
        ->name('correo.form');

    // Ruta para PROCESAR el envío del formulario
    Route::post('/enviar-correo', [CorreoController::class, 'sendMail'])
        ->name('correo.send');

    // --- NUEVAS RUTAS DE POKÉMON ---

    // Ruta para la lista (Index)
    // La nombramos 'listar_pokemon' para que coincida con tu vista
    Route::get('/pokemon', [ApiController::class, 'index'])
        ->name('listar_pokemon');

    // Ruta para el detalle (Show)
    Route::get('/pokemon/{nombre}', [ApiController::class, 'show'])
        ->name('pokemon.show');

    // --- NUEVAS RUTAS RICK Y MORTY ---
    Route::get('/rickandmorty', [ApiController::class, 'rickAndMortyIndex'])
        ->name('rickandmorty.index');

    Route::get('/rickandmorty/{id}', [ApiController::class, 'rickAndMortyShow'])
        ->name('rickandmorty.show');

});