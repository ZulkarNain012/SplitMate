<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;

Route::view('/', 'pages.landing')->name('home');

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->name('logout');

     Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


          Route::get('/groups/create', [GroupController::class, 'create'])
        ->name('groups.create');

    Route::post('/groups', [GroupController::class, 'store'])
        ->name('groups.store');

      Route::get('/groups/{id}', [GroupController::class, 'show'])
    ->name('groups.show');

    Route::post('/groups/{id}/members', [GroupController::class, 'addMember'])
    ->name('groups.members.store');

    Route::delete(
    '/groups/{groupId}/members/{userId}',
    [GroupController::class, 'removeMember']
)->middleware('auth')->name('groups.members.destroy');


    Route::get('/groups/{groupId}/expenses/create',
        [ExpenseController::class, 'create']
    )->name('expenses.create');

    Route::post('/groups/{groupId}/expenses',
        [ExpenseController::class, 'store']
    )->name('expenses.store');


