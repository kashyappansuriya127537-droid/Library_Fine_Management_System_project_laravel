<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryFineController;
Route::get('/',fn()=>redirect()->route('fines.index'));
Route::resource('fines',LibraryFineController::class)->except(['show']);
