<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ManufacturingController;
use App\Http\Controllers\FrozenVegetablesController;
use App\Http\Controllers\ExhibitionsController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/manufacturing-excellence', [ManufacturingController::class, 'index'])->name('manufacturing');
Route::get('/frozen-vegetables', [FrozenVegetablesController::class, 'index'])->name('frozen-vegetables');
Route::get('/exhibitions', [ExhibitionsController::class, 'index'])->name('exhibitions');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
// Testing Git change detection