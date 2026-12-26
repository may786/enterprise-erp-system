<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController as Inventory;
Route::get('/',[Inventory::class,'index']);
Route::post('/products',[Inventory::class,'create']);
Route::post('/movements',[Inventory::class,'move']);
