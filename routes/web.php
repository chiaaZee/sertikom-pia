<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;
use App\Livewire\CategoryIndex;

Route::get('/', [ItemController::class, 'index']);

Route::resource('items', ItemController::class);
Route::get('/categories', CategoryIndex::class)->name('categories.index');