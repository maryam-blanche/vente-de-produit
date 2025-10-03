<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitsController;

Route::get('/',[ProduitsController::class, 'index'])->name('produits.index');
Route::get('/produits/create',[ProduitsController::class, 'create'])->name('produits.create'); 
Route::post('/store',[ProduitsController::class, 'store'])->name('produits.store');
Route::get('/produits/{produit}/edit', [ProduitsController::class, 'edit'])->name('produits.edit');
Route::put('produit/{produit}/update', [ProduitsController::class, 'update'])->name('produits.update');
Route::delete('produit/{produit}/delete', [ProduitsController::class, 'delete'])->name('produits.delete');
