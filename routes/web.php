<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Página inicial: direciona para o login
Route::get('/', function () {
    return redirect('/login');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'active'])
    ->name('dashboard');

// Rotas de contatos (protegidas por autenticação e usuário ativo)
Route::middleware(['auth', 'active'])->group(function () {
    // Deve vir antes do resource para não ser interpretado como {contact}
    Route::get('/contacts/export/pdf', [ContactController::class, 'exportPdf'])
        ->name('contacts.pdf');

    Route::resource('contacts', ContactController::class);
});

// Rotas do administrador
Route::middleware(['auth', 'active', 'is_admin'])->group(function () {

    Route::get('/admin/users', [AdminController::class, 'index'])
        ->name('admin.users');

    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])
        ->name('admin.users.toggle');

});

// Rotas do perfil
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Rotas de autenticação
require __DIR__.'/auth.php';