<?php
use App\Http\Controllers\DestinasiController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/destinasi', [DestinasiController::class, 'destinasi']);
