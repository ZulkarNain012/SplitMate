<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SettlementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin;

Route::view('/', 'pages.landing')->name('home');
Route::view('/home', 'pages.landing')->name('home');
Route::view('/about', 'pages.partials.about-content')->name('about');

// Admin Dashboard
Route::get('/admin/dashboard', [Admin\DashboardController::class, 'index'])
    ->name('admin.dashboard');


Route::get('/admin/users', [Admin\UserController::class, 'index'])
    ->name('admin.users.index');

Route::get('/admin/groups', [Admin\GroupController::class, 'index'])
    ->name('admin.groups.index');
Route::get('/admin/expenses', [Admin\ExpenseController::class, 'index'])
    ->name('admin.expenses.index');

// Admin Settlements
Route::get('/admin/settlements', [Admin\SettlementController::class, 'index'])
    ->name('admin.settlements.index');

Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    // Login
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

Route::view('/contact', 'pages.partials.contact-content')->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');



Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Group Routes
    Route::get('/groups/create', [GroupController::class, 'create'])
        ->name('groups.create');

    Route::post('/groups', [GroupController::class, 'store'])
        ->name('groups.store');

    Route::get('/groups/{id}', [GroupController::class, 'show'])
        ->name('groups.show');

    Route::delete('/groups/{id}', [GroupController::class, 'destroy'])
        ->name('groups.destroy');

    Route::post('/groups/{id}/members', [GroupController::class, 'addMember'])
        ->name('groups.members.store');

    Route::delete('/groups/{groupId}/members/{userId}', [GroupController::class, 'removeMember'])
        ->name('groups.members.destroy');


    // Expense Routes
    Route::get('/groups/{groupId}/expenses/create', [ExpenseController::class, 'create'])
        ->name('expenses.create');

    Route::post('/groups/{groupId}/expenses', [ExpenseController::class, 'store'])
        ->name('expenses.store');


    // Settlement Routes
    Route::post('/groups/{groupId}/settlements', [SettlementController::class, 'store'])
        ->name('settlements.store');

    // Delete Expense
    Route::delete('/groups/{groupId}/expenses/{expenseId}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    Route::delete(
        '/groups/{groupId}/settlements/{settlementId}',
        [SettlementController::class, 'destroy']
    )->name('settlements.destroy');
});
