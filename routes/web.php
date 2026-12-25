<?php
use Illuminate\Support\Facades\Route;
Route::get('/',fn()=>response()->json(['message'=>'Ecommerce Sanctum API']));
