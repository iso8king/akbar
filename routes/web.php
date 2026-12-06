<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\KasAuthController;
use App\Http\Controllers\KasTransaksiController;


Route::get('/', function () {
    return redirect('/kas/laporan');
});

Route::get('/register', [KasAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [KasAuthController::class, 'register']);

Route::get('/login', [KasAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [KasAuthController::class, 'login']);
Route::post('/logout', [KasAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/kas/laporan', [KasTransaksiController::class, 'index']);
    Route::get('/kas/transaksi/{id}', [KasTransaksiController::class, 'detail']);
    Route::get('/kas/laporan/pdf', [KasTransaksiController::class, 'exportPdf']);
    Route::get('/kas/laporan/excel', [KasTransaksiController::class, 'exportExcel']);

    Route::post('/kas/transaksi', [KasTransaksiController::class, 'store']);
});