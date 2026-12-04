<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('repuesto.index');
});

// TEMPORAL: diagnóstico de producción, borrar cuando se resuelva.
Route::get('/diag', function () {
    $out = [
        'php' => PHP_VERSION,
        'laravel' => app()->version(),
        'app_env' => app()->environment(),
        'app_debug' => config('app.debug'),
        'app_key_set' => filled(config('app.key')),
        'app_url' => config('app.url'),
        'session_driver' => config('session.driver'),
        'cache_store' => config('cache.default'),
        'view_compiled' => config('view.compiled'),
        'view_compiled_writable' => @is_writable(config('view.compiled')),
        'storage_writable' => @is_writable(storage_path('framework')),
        'ext_intl' => extension_loaded('intl'),
        'ext_pdo_mysql' => extension_loaded('pdo_mysql'),
        'ext_mbstring' => extension_loaded('mbstring'),
        'ext_fileinfo' => extension_loaded('fileinfo'),
        'deploy_commit' => substr((string) env('VERCEL_GIT_COMMIT_SHA'), 0, 7),
        'deploy_url' => env('VERCEL_URL'),
        'config_cached' => app()->configurationIsCached(),
        'db_user' => config('database.connections.mysql.username'),
        'db_host' => config('database.connections.mysql.host'),
        'db_port' => config('database.connections.mysql.port'),
        'db_name' => config('database.connections.mysql.database'),
        'db_pass_len' => strlen((string) config('database.connections.mysql.password')),
        'db_pass_sha12' => substr(hash('sha256', (string) config('database.connections.mysql.password')), 0, 12),
        'db_pass_has_edge_space' => (string) config('database.connections.mysql.password') !== trim((string) config('database.connections.mysql.password')),
    ];

    try {
        \DB::connection()->getPdo();
        $out['db'] = 'ok';
        $out['tables'] = count(\DB::select('show tables'));
        $out['repuestos'] = \App\Models\Part::count();
    } catch (\Throwable $e) {
        $out['db_error'] = get_class($e).': '.$e->getMessage();
    }

    try {
        session(['diag' => 1]);
        $out['session_ok'] = session('diag') === 1;
    } catch (\Throwable $e) {
        $out['session_error'] = get_class($e).': '.$e->getMessage();
    }

    $vistas = [
        'repuesto.index' => fn () => app(PartController::class)->index()->render(),
        'auth.login' => fn () => view('auth.login')->render(),
    ];

    foreach ($vistas as $nombre => $render) {
        try {
            $render();
            $out[$nombre] = 'ok';
        } catch (\Throwable $e) {
            $out[$nombre.'_error'] = get_class($e).': '.$e->getMessage().' @ '.basename($e->getFile()).':'.$e->getLine();
        }
    }

    return response()->json($out, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
});

// Catálogo público
Route::get('/repuesto', [PartController::class, 'index'])->name('repuesto.index');

// Acceso
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Administración: solo usuarios autenticados.
// Las rutas literales van antes de /repuesto/{id} para que no las capture.
Route::middleware('auth')->group(function () {
    Route::get('/repuesto/crear', [PartController::class, 'create'])->name('repuesto.create');
    Route::post('/repuesto', [PartController::class, 'store'])->name('repuesto.store');
    Route::get('/repuesto/{id}/editar', [PartController::class, 'edit'])->name('repuesto.edit');
    Route::put('/repuesto/{id}', [PartController::class, 'update'])->name('repuesto.update');
    Route::get('/repuesto/{id}/eliminar', [PartController::class, 'eliminar'])->name('repuesto.eliminar');
    Route::delete('/repuesto/{id}', [PartController::class, 'destroy'])->name('repuesto.destroy');
});

// Detalle público (siempre al final)
Route::get('/repuesto/{id}', [PartController::class, 'show'])->name('repuesto.show');
