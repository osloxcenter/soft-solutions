<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuoteController;
use App\Models\Formation;
use App\Models\Product;
use App\Models\Partner;
use Illuminate\Support\Facades\Route;

// Page d'accueil (Landing Page)
Route::get('/', function () {
    return view('home', [
        'products'   => Product::latest()->take(4)->get(),
        'formations' => Formation::latest()->take(4)->get(),
        'partners'   => Partner::where('is_active', true)->orderBy('sort_order')->latest()->get(),
    ]);
})->name('home');

// Changement de langue FR / EN
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['fr', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Catalogue public Produits & Formations (accessible à tous)
Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/formations', [FormationController::class, 'index'])->name('formations.index');

// Formulaire de demande de devis / quote (accessible à tous)
Route::post('/devis', [QuoteController::class, 'store'])->name('quotes.store');

// Routes protégées (Création, Édition, Suppression contrôlées par Policies)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/dashboard/users/{user}/role', [DashboardController::class, 'updateUserRole'])->name('dashboard.users.role');
    Route::delete('/dashboard/users/{user}', [DashboardController::class, 'destroyUser'])->name('dashboard.users.destroy');

    Route::resource('products', ProductController::class)->except(['index', 'show']);
    Route::resource('formations', FormationController::class)->except(['index', 'show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');
});

require __DIR__.'/auth.php';
