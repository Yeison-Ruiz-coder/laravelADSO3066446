<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SaludoController;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\OrmController;



Route::get('consultaOrm', [OrmController::class, 'consulta']);


Route::get('create', [CategoryController::class, 'create']);
Route::post('store', [CategoryController::class, 'store'])->name('category.store');





Route::get('curso/list',[CursoController::class,'index'])->name('curso.index');
Route::get('curso/create',[CursoController::class,'create']);
Route::post('curso/store', [CursoController::class,'store'])->name('curso.store');
Route::get('curso/{curso}',[CursoController::class,'show'])->name('curso.show');
Route::put('curso/{curso}',[CursoController::class,'update'])->name('curso.update');
Route::delete('curso/{curso}',[CursoController::class,'destroy'])->name('curso.destroy');
Route::get('curso/{curso}/edit',[CursoController::class,'edit'])->name('curso.edit');



Route::get('post/list', [PostController::class, 'index'])->name('post.index');
Route::get('post/create', [PostController::class, 'create'])->name('post.create');
Route::post('post/store', [PostController::class, 'store'])->name('post.store');
Route::get('post/{post}', [PostController::class, 'show'])->name('post.show');
Route::put('post/{post}', [PostController::class, 'update'])->name('post.update');
Route::delete('post/{post}', [PostController::class, 'destroy'])->name('post.destroy');
Route::get('post/{post}/edit', [PostController::class, 'edit'])->name('post.edit');



Route::get('categories/list', [CategoryController::class, 'index'])->name('category.index');
Route::get('categories/create', [CategoryController::class, 'create'])->name('category.create');