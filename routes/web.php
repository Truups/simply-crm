<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LeadsController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {
    Route::get('/user/seach', [UserController::class, 'search'])->name('user.search');
    Route::resource('user', UserController::class);

    Route::get('/customer/search', [CustomerController::class, 'search'])->name('customer.search');
    Route::resource('customer', CustomerController::class);


    Route::get('/leads', [LeadsController::class, 'getListLeads']);
    Route::get('/leads/create', [LeadsController::class, 'createLeadsPage'])->name('leads.create');
    Route::post('/leads', [LeadsController::class, 'storeLeads'])->name('leads.store');
    Route::delete('/leads/delete/{id}', [LeadsController::class, 'delete'])->name('leads.delete');
    Route::get('/leads/{lead}/edit', [LeadsController::class, 'editLeads'])->name('leads.edit');
    Route::put('/leads/{lead}', [LeadsController::class, 'updateLeads'])->name('leads.update');

    // Logout
    Route::post('logout', [LoginController::class, 'logout'])->name('logout.attempt');
});

Route::middleware('guest')->group(function () {
    Route::view('login', 'auth.login')->name('login-form');

    Route::post('login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});
