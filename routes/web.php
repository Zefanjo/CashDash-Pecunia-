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
    return view('auth/login');
});

Route::get('/home', function () {
    return view('home/home');
})->name('home');

//Route::get('/transactions', function () {
//    return view('home/transactions');
//});

Route::get('/settings', function () {
    return view('home/settings');
});

Route::get('/expenses', function () {
    return view('home/expenses');
});

Route::get('/change-user', function () {
    return view('auth.change-user');
});

Route::resource('user', \App\Http\Controllers\UserController::class);

Route::resource('transaction', \App\Http\Controllers\TransactionsController::class);
Route::post('transaction/topaid/{transaction}', [\App\Http\Controllers\TransactionsController::class, 'toPaid'])->name('transaction.topaid');

Route::resource('expenses', \App\Http\Controllers\ExpensesController::class);

//use App\Http\Controllers\LoginController;

//Route::resource('login', LoginController::class);




