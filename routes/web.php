<?php

use App\Http\Controllers\HomeC;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () { 
     return view('test'); 
 }); 
Route::get('/dashboard',[HomeC::class, 'index'])->name('dashboard.index'); 