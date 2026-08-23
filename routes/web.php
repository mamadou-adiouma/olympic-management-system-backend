<?php

use App\Http\Controllers\SoapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/docs', function (Request $request) {
    $file = $request->query('file', 'api-docs.json');
    $path = storage_path('api-docs/' . basename((string) $file));

    if (file_exists($path)) {
        return response()->file($path, ['Content-Type' => 'application/json']);
    }

    return response()->json([
        'openapi' => '3.0.1',
        'info' => [
            'title' => 'Olympic Management System API',
            'version' => '1.0.0',
            'description' => 'API REST pour la gestion des Jeux Olympiques de la Jeunesse de Dakar 2026.',
        ],
        'servers' => [['url' => url('/')]],
        'paths' => [],
    ]);
})->name('l5-swagger.default.docs');

Route::get('/api/documentation', function (Request $request) {
    $controller = app(\L5Swagger\Http\Controllers\SwaggerController::class);
    $config = array_replace_recursive(
        config('l5-swagger.defaults', []),
        config('l5-swagger.documentations.default', [])
    );

    return $controller->api($request->merge([
        'documentation' => 'default',
        'config' => $config,
    ]));
})->name('l5-swagger.default.api');

Route::withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->match(['GET', 'POST'], '/soap', [SoapController::class, 'handle']);
Route::get('/soap/wsdl', [SoapController::class, 'wsdl']);
