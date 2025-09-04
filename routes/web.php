<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// Portfolio routes
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/portfolio', [PortfolioController::class, 'portfolio'])->name('portfolio');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');

// Contact form routes
Route::post('/contact/store', [PortfolioController::class, 'storeMessage'])->name('contact.store');

// Admin route untuk melihat pesan
Route::get('/admin/messages', [PortfolioController::class, 'viewMessages'])->name('admin.messages');

Route::delete('/messages/{id}', [PortfolioController::class, 'deleteMessage'])->name('messages.delete');
