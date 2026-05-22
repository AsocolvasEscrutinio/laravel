<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\VerifyOtp;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Testigo\Dashboard as TestigoDashboard;
use App\Livewire\Admin\HistorialActividad;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ExportController;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas públicas (solo para invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

// Rutas que requieren autenticación
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/verify-otp', VerifyOtp::class)->name('verify-otp');
    Route::get('/dashboard', TestigoDashboard::class)->name('dashboard');
    Route::get('/admin/dashboard', AdminDashboard::class)->name('admin.dashboard');

    // Gestión de testigos (admin)
    Route::prefix('admin/usuarios')->name('admin.users.')->group(function () {
        Route::get('/',            [UserController::class, 'index'])->name('index');
        Route::get('/admins',      [UserController::class, 'admins'])->name('admins');
        Route::get('/crear',       [UserController::class, 'create'])->name('create');
        Route::get('/check-mesa',  [UserController::class, 'checkMesa'])->name('checkMesa');
        Route::post('/',           [UserController::class, 'store'])->name('store');
        Route::get('/{user}/editar',         [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}',                [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle',       [UserController::class, 'toggleActivo'])->name('toggle');
        Route::delete('/{user}',             [UserController::class, 'destroy'])->name('destroy');
    });

    // Historial de actividad
    Route::get('/admin/historial', HistorialActividad::class)->name('admin.historial');

    // Exportar datos
    Route::get('/admin/exportar-xlsx', [ExportController::class, 'exportXlsx'])->name('admin.export.xlsx');
    Route::get('/admin/exportar-csv', [ExportController::class, 'exportCsv'])->name('admin.export.csv');
});