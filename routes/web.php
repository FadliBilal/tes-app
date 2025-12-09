<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

/**
 * ============================================
 * ROUTE UNTUK HALAMAN UTAMA
 * ============================================
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

/**
 * ============================================
 * ROUTE RESOURCE UNTUK ITEM (CRUD)
 * ============================================
 * 
 * Route::resource('items', ItemController::class) akan membuat:
 * - GET    /items              -> items.index   (Tampilkan semua items)
 * - GET    /items/create       -> items.create  (Form tambah item)
 * - POST   /items              -> items.store   (Simpan item baru)
 * - GET    /items/{id}         -> items.show    (Tampilkan detail item)
 * - GET    /items/{id}/edit    -> items.edit    (Form edit item)
 * - PUT    /items/{id}         -> items.update  (Update item)
 * - DELETE /items/{id}         -> items.destroy (Hapus item)
 */
Route::resource('items', ItemController::class);
