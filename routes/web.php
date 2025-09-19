<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// タスク用のGET/POST
Route::match(['get', 'post'], '/tasks', [TaskController::class, 'store'])
     ->withoutMiddleware([
        \App\Http\Middleware\VerifyCsrfToken::class,
        // \Illuminate\Session\Middleware\StartSession::class
     ]);

// CSRFなしテスト用POST
Route::post('/test-no-csrf', function () {
    return response()->json(['ok' => true]);
})->withoutMiddleware([
    \App\Http\Middleware\VerifyCsrfToken::class,
    // \Illuminate\Session\Middleware\StartSession::class
]);

?>
