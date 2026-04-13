<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

//Rotas do Blog

//Rotas da página de Posts
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/post/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/noticia/{slug}', [BlogController::class, 'show'])->name('noticia.show');

//Rotas das páginas de login e registro
Route::get('/login', [AuthController::class, 'areaLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/admin-registro', [AuthController::class, 'areaRegistro'])->name('registro.index');
Route::post('/admin-registro', [AuthController::class, 'store'])->name('registro');


//Rotas protegidas do local de Admin
Route::middleware('auth')->group(function() {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/posts/create', [AdminController::class, 'create'])->name('admin.posts.create');
    Route::post('/admin/posts', [AdminController::class, 'store'])->name('admin.posts.store');
    Route::delete('/admin/posts/{id}', [AdminController::class, 'destroy'])->name('admin.posts.destroy');
    Route::get('/admin/posts/{id}/edit', [AdminController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/admin/posts/{id}', [AdminController::class, 'update'])->name('admin.posts.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});