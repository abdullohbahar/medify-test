<?php

use App\Http\Controllers\ItemCategoriesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);

Route::get('/master-items/excel', [App\Http\Controllers\MasterItemsController::class, 'excel']);

Route::prefix('/item-category')->group(function () {
    Route::get('/', [ItemCategoriesController::class, 'index'])->name('item-category.index');

    Route::get('/form/{id?}', [ItemCategoriesController::class, 'form'])->name('item-category.form');
    Route::get('/view/{kode}', [ItemCategoriesController::class, 'singleView'])->name('item-category.singleView');

    Route::post('/create', [ItemCategoriesController::class, 'save'])->name('item-category.create');
    Route::put('/update/{id}', [ItemCategoriesController::class, 'save'])->name('item-category.update');

    Route::get('/delete/{id}', [ItemCategoriesController::class, 'delete'])->name('item-category.delete');

    Route::get('/pdf/{id}', [ItemCategoriesController::class, 'exportPdf'])->name('item-category.exportPdf');
});


Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);
