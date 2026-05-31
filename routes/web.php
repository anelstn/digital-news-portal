<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\MailDemoController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsController::class, 'index'])->name('home');
Route::get('/language/{locale}', [LocalizationController::class, 'switch'])->name('language.switch');
Route::get('/locale/{locale}', [LocalizationController::class, 'switch'])->name('locale.switch');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
Route::get('/news/{news}/video', [NewsController::class, 'streamLocalVideo'])->name('news.video');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/mail-demo', [MailDemoController::class, 'index'])->name('mail.demo');
    Route::post('/mail-demo', [MailDemoController::class, 'send'])->name('mail.demo.send');

    Route::get('/dashboard', [NewsController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/dashboard/news', [NewsController::class, 'store'])->name('news.store');
    Route::get('/dashboard/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/dashboard/news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/dashboard/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    Route::get('/admin/messages', [AdminController::class, 'messages'])->name('admin.messages');
});
