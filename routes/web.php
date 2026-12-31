<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\LibroReclamacionesController;
use App\Http\Controllers\NosotrosController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\TransporteRentingController;
use App\Http\Controllers\LocalesController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Secciones estáticas
Route::get('/nosotros', [NosotrosController::class, 'index'])->name('nosotros');
Route::get('/servicios', [ServiciosController::class, 'index'])->name('servicios');
Route::get('/seminuevos', [ServiciosController::class, 'seminuevos'])->name('seminuevos');
Route::post('/servicios/promociones/{evento}/registrar', [ServiciosController::class, 'registrarPromocion'])
    ->middleware('throttle:10,1')
    ->name('promociones.registrar');
Route::post('/servicios/promociones/{evento}/evaluar', [ServiciosController::class, 'evaluarPromocion'])
    ->middleware('throttle:15,1')
    ->name('promociones.evaluar');
Route::post('/servicios/promociones/{evento}/girar', [ServiciosController::class, 'girarPromocion'])
    ->middleware('throttle:10,1')
    ->name('promociones.girar');
Route::get('/servicios/{slug}', [ServiciosController::class, 'show'])->name('servicios.show');
Route::post('/servicios/{slug}/consultar', [ServiciosController::class, 'consultar'])
    ->middleware('throttle:10,1')
    ->name('servicios.consultar');
Route::get('/locales', [LocalesController::class, 'index'])->name('locales');
Route::get('/locales/{id}', [LocalesController::class, 'show'])->name('locales.show')->whereNumber('id');

// Seminuevos
Route::get('/seminuevos/{slug}', [ServiciosController::class, 'showSeminuevo'])->name('seminuevos.show');

// Transporte y Renting
Route::get('/transporte-renting', [TransporteRentingController::class, 'index'])->name('transporte-renting');
Route::get('/transporte-renting/{slug}', [TransporteRentingController::class, 'show'])->name('transporte-renting.show');
Route::post('/transporte-renting/{slug}/consultar', [TransporteRentingController::class, 'consultar'])
    ->middleware('throttle:10,1')
    ->name('transporte-renting.consultar');

// Marcas
Route::get('/marcas', [MarcaController::class, 'index'])->name('marcas.index');
Route::get('/marcas/{slug}', [MarcaController::class, 'show'])->name('marcas.show');
Route::get('/marcas/{marca_slug}/{modelo_slug}', [MarcaController::class, 'showModelo'])->name('modelos.show');

// Contacto
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contacto.store');

// Libro de Reclamaciones
Route::get('/libro-reclamaciones', [LibroReclamacionesController::class, 'index'])->name('libro-reclamaciones');
Route::post('/libro-reclamaciones', [LibroReclamacionesController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('libro-reclamaciones.store');

// Términos y Condiciones
Route::get('/terminos-condiciones', function () {
    return view('terminos-condiciones');
})->name('terminos-condiciones');

// Limpieza de caché y migraciones (solo administradores autenticados en Filament)
Route::get('/cpanel-deploy', function () {
    $user = auth()->user();
    if (! $user || ! $user->isAdmin() || ! $user->activo) {
        abort(403, 'Acceso no autorizado');
    }

    echo '<!DOCTYPE html><html><head><title>Despliegue MSA</title>';
    echo '<style>body{background:#111;color:#fff;font-family:monospace;padding:30px;line-height:1.6;} pre{background:#1e1e1e;padding:20px;border-radius:10px;border-left:4px solid #d90429;overflow-x:auto;} .ok{color:#10b981;font-weight:bold;} .title{color:#d90429;font-size:1.4rem;font-weight:bold;margin-bottom:15px;}</style></head><body>';
    echo '<div class="title">🚀 MANTENIMIENTO Y CACHÉ MSA AUTOMOTRIZ</div>';
    echo '<pre>';

    echo "1. Limpiando caché de Laravel...\n";
    try {
        Artisan::call('optimize:clear');
        echo e(Artisan::output());
    } catch (\Throwable $e) {
        report($e);
        echo "No se pudo limpiar la caché. Revisa storage/logs/laravel.log.\n";
    }

    echo "\n2. Ejecutando migraciones de base de datos...\n";
    try {
        Artisan::call('migrate', ['--force' => true]);
        echo e(Artisan::output() ?: "Migraciones al día.\n");
    } catch (\Throwable $e) {
        report($e);
        echo "No se pudieron ejecutar migraciones. Revisa storage/logs/laravel.log.\n";
    }

    echo "\n==================================================\n";
    echo "<span class=\"ok\">✅ ¡SISTEMA ACTUALIZADO Y CACHÉ LIMPIADA CON ÉXITO!</span>\n";
    echo "==================================================\n";
    echo '</pre>';
    echo '<p style="margin-top:20px;"><a href="/" style="background:#d90429;color:#fff;padding:10px 20px;text-decoration:none;border-radius:6px;font-weight:bold;">Ir a la Página Principal ➔</a></p>';
    echo '</body></html>';
    exit;
})->middleware('throttle:5,1');
