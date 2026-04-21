<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesdController;
use App\Http\Controllers\ProductsdController;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dsahboard');

Route::prefix('categories')->group(function() {
    Route::get('',[CategoriesController::class, 'index'])->name('categories.index');
    Route::get('/create',[CategoriesController::class, 'create'])->name('categories.create');
    Route::post('',[CategoriesController::class, 'store'])->name('categories.store');
    Route::get('/{id}',[CategoriesController::class, 'show'])->name('categories.show');
    Route::get('/{id}/edit',[CategoriesController::class, 'edit'])->name('categories.edit');
    Route::put('/{id}',[CategoriesController::class, 'update'])->name('categories.update');
    Route::delete('/{id}',[CategoriesController::class, 'destroy'])->name('categories.destroy');

});

Route::prefix('products')->group(function() {
    Route::get('',[ProductController::class, 'index'])->name('product.index');
    Route::get('/create',[ProductController::class, 'create'])->name('product.create');
    Route::post('',[ProductController::class, 'store'])->name('product.store');
    Route::get('/{id}',[ProductController::class, 'show'])->name('product.show');
    Route::get('/{id}/edit',[ProductController::class, 'edit'])->name('product.edit');
    Route::put('/{id}',[ProductController::class, 'update'])->name('product.update');
    Route::delete('/{id}',[ProductController::class, 'destroy'])->name('product.destroy');

});