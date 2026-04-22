<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AbsensiController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

// LOGIN
Route::get('/login',[AuthController::class,'index'])->name('login');
Route::post('/login',[AuthController::class,'login']);

// LOGOUT
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:user'])->group(function () {

    Route::get('/dashboard',[UserController::class,'dashboard']);

    Route::get('/absensi',[AbsensiController::class,'create']);
    Route::post('/absensi',[AbsensiController::class,'store']);

    Route::get('/absensi-saya',[AbsensiController::class,'index']);
    Route::post('/pulang/{id}',[AbsensiController::class,'pulang']);
});

Route::middleware('auth')->get('/absensi/success', function () {
    return view('absensi.success');
})->name('absensi.success');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])->group(function () {

    // dashboard + filter + search jadi 1
    Route::get('/admin',[AdminController::class,'index']);

    // detail user
    Route::get('/admin/user/{id}',[AdminController::class,'detail']);

    //export Excel
    Route::get('/export-absensi', [AdminController::class, 'export']);
});
Route::get('/admin/edit/{id}', [AdminController::class, 'edit']);
Route::put('/admin/update/{id}', [AdminController::class, 'update']);
Route::delete('/admin/delete/{id}', [AdminController::class, 'destroy']);