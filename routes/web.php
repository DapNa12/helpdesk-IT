<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\RatingReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/search', [ArticleController::class, 'quickSearch'])->name('articles.quick-search');
Route::post('/api/ai-chat', AiChatController::class)->middleware('throttle:ai-chat')->name('ai.chat');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::post('/artikel/{article}/rating', [RatingController::class, 'store'])->name('articles.rating');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::prefix('dashboard')->middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('articles', AdminArticleController::class)
        ->except(['show'])
        ->names('dashboard.articles');
    Route::patch('articles/{article}/status', [AdminArticleController::class, 'toggleStatus'])
        ->name('dashboard.articles.toggle-status');
    Route::delete('articles/{article}/images/{image}', [AdminArticleController::class, 'destroyImage'])
        ->name('dashboard.articles.images.destroy');

    Route::get('laporan-rating', [RatingReportController::class, 'index'])->name('dashboard.ratings');
});

Route::prefix('dashboard')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->names('dashboard.categories');
    Route::resource('users', UserController::class)
        ->except(['show'])
        ->names('dashboard.users');
});
