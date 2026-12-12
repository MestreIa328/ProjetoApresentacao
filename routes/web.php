<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. ÁREA PÚBLICA (Vitrine)
// ==========================================
Route::get('/', [CursoController::class, 'index'])->name('home');
Route::get('/tecnologia', [CursoController::class, 'tecnologia'])->name('tecnologia.index');
Route::get('/teologia', [CursoController::class, 'teologia'])->name('teologia.index');

// ==========================================
// 2. ÁREA PRIVADA (Somente Thiago Logado)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Dashboard corrigido: Agora ele SEMPRE passa pelo Controller
    Route::get('/dashboard', [CursoController::class, 'dashboard'])->name('dashboard');

    // Rotas de Gerenciamento de Cursos
    Route::get('/cursos/create', [CursoController::class, 'create'])->name('cursos.create');
    Route::post('/cursos', [CursoController::class, 'store'])->name('cursos.store');
    Route::get('/cursos/edit/{id}', [CursoController::class, 'edit'])->name('cursos.edit');
    Route::put('/cursos/update/{id}', [CursoController::class, 'update'])->name('cursos.update');
    Route::delete('/cursos/{id}', [CursoController::class, 'destroy'])->name('cursos.destroy');
    
    // Rotas de Perfil (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 3. ROTAS COMPLEMENTARES
// ==========================================

// Rota de detalhes (sempre por último para não dar 404 no 'create')
Route::get('/cursos/{id}', [CursoController::class, 'show'])->name('cursos.detalhes');

require __DIR__.'/auth.php';