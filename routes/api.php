<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    Route::middleware('role:professor,direcao,coordenacao,secretaria,gestao,administrador')
        ->get('/students', [StudentController::class, 'index']);
    Route::middleware('role:professor,direcao,coordenacao,secretaria,gestao,administrador')
        ->get('/students/{student}', [StudentController::class, 'show'])->whereNumber('student');
    Route::middleware('role:secretaria,administrador')
        ->post('/students', [StudentController::class, 'store']);
    Route::middleware('role:secretaria,direcao,coordenacao,administrador')
        ->match(['put', 'patch'], '/students/{student}', [StudentController::class, 'update'])->whereNumber('student');
    Route::middleware('role:secretaria,administrador')
        ->delete('/students/{student}', [StudentController::class, 'destroy'])->whereNumber('student');

    Route::middleware('role:professor,direcao,coordenacao,secretaria,administrador')
        ->get('/attendances', [AttendanceController::class, 'index']);
    Route::middleware('role:professor,direcao,coordenacao,secretaria,administrador')
        ->get('/attendances/{attendance}', [AttendanceController::class, 'show'])->whereNumber('attendance');
    Route::middleware('role:professor')
        ->post('/attendances', [AttendanceController::class, 'store']);
    Route::middleware('role:professor')
        ->match(['put', 'patch'], '/attendances/{attendance}', [AttendanceController::class, 'update'])->whereNumber('attendance');
});
