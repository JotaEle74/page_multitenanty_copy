<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Página pública principal
Route::get('/', function () {return Inertia::render('Public/Inicio', ['appName' => config('app.name'),]);})->name('public.home');

// Página Nosotros (pública)
Route::get('/nosotros', function () {
    return Inertia::render('Public/NosotrosPage', ['appName' => config('app.name')]);
})->name('public.nosotros');

// Página Escuela dinámica (pública)
Route::get('/{slug}', function ($slug) {
    return Inertia::render('Public/EscuelasPage', ['slug' => $slug, 'appName' => config('app.name')]);
})->name('public.escuela');

Route::get('/escuela/{slug}/nosotros', function ($slug) {
    return Inertia::render('Public/NosotrosEscuelaPage', ['slug' => $slug, 'appName' => config('app.name')]);
})->name('public.escuela.nosotros');

Route::get('/escuela/{slug}', function ($slug) {
    return Inertia::render('Public/ProgramasPage', ['slug' => $slug, 'appName' => config('app.name')]);
})->name('public.escuela.programa');

Route::get('/escuela/{slug}/documentos', function ($slug){
    return Inertia::render('Public/DocumentosPage', ['slug' => $slug, 'appName' => config('app.name')]);
})->name('public.escuela.documentos');

Route::get('/escuela/{slug}/publicaciones', function ($slug){
    return Inertia::render('Public/PublicacionesPage', ['slug' => $slug, 'appName' => config('app.name')]);
})->name('public.escuela.publicaciones');
// Dashboard privado por defecto de Breeze
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/private-page', function () {
        return Inertia::render('PrivatePage');
    })->name('private.page');
});

require __DIR__.'/auth.php';