<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriItems;
use App\Http\Controllers\MasterItemsController;
use App\Http\Controllers\MasterItem;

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
Route::get('/master-items', [App\Http\Controllers\MasterItem::class, 'index']);
Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);


Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);

Route::get('kategori_item', [KategoriItems::class, 'index']);
Route::post('kategori/store', [KategoriItems::class, 'insert'])->name("kategori/store");
Route::put('kategori.update', [KategoriItems::class, 'update'])->name("kategori.update");
Route::delete('kategori_destroy', [KategoriItems::class, 'destroy'])->name('kategori_destroy');
Route::get('kategori/{id}/items', [KategoriItems::class, 'showItems'])->name('kategori.items');
Route::get('/kategori_item', [KategoriItems::class, 'index'])->name('kategori_item');
Route::get('/master-items', [MasterItemsController::class, 'index'])->name('master-items');

Route::get('data_item', [MasterItem::class, 'index'])->name('data_item');
Route::post('/items/store', [MasterItem::class, 'store'])->name('items.store');

Route::put('/items/{id}', [MasterItem::class, 'update'])->name('items.update');
Route::delete('/items/{id}', [MasterItem::class, 'destroy'])->name('items.destroy');
