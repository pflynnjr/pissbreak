<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/api/chat', [ChatController::class, 'send'])->name('api.chat')->middleware('throttle:20,1');
    Route::post('/posts', [DashboardController::class, 'storePost'])->name('posts.store');
    Route::post('/teams/join', [DashboardController::class, 'joinTeam'])->name('teams.join');

    Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
    Route::get('/downloads/{download}', [DownloadController::class, 'download'])->name('downloads.download');

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');

        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::post('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('admin.users.approve');
        Route::post('/users/{user}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

        Route::post('/teams', [AdminController::class, 'storeTeam'])->name('admin.teams.store');
        Route::post('/teams/{team}/password', [AdminController::class, 'resetTeamPassword'])->name('admin.teams.password');

        Route::post('/users/teams', [AdminController::class, 'addUserToTeam'])->name('admin.users.teams');
        Route::post('/join-requests/{joinRequest}', [AdminController::class, 'handleJoinRequest'])->name('admin.join-requests');
    });
});
