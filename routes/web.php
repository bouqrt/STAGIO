<?php

use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\EntrepriseController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\ProfileController;
use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::post('/demo/{role}', function (string $role) {
    abort_unless(config('stagio.demo'), 404);
    $user = User::where('role', $role)->where('email', $role.'0@example.invalid')->firstOrFail();
    auth()->login($user);
    request()->session()->regenerate();
    return redirect()->route('dashboard');
})->whereIn('role', ['student','entreprise'])->middleware('throttle:15,1')->name('demo.start');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', \App\Http\Controllers\DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/mes-candidatures/{id}/cv', [CandidatureController::class, 'showCv'])->name('student.cv');
    Route::post('/favoris/{offre}', [OffreController::class, 'save'])->name('saved.toggle');
    // Show the current student's applications.
    Route::get('/mes-candidatures', [CandidatureController::class, 'index'])->name('student.applications');
    // Store a new application for an offer.
    Route::post('/offres/{id}/apply', [CandidatureController::class, 'store'])->name('candidatures.store');
});

Route::middleware(['auth', 'role:entreprise'])->group(function () {
    Route::get('/entreprise/dashboard', function () {
        return redirect()->route('dashboard');
    });

    // Create a simple entreprise profile.
    Route::get('/entreprise/profile', [EntrepriseController::class, 'create'])->name('entreprise.create');
    Route::post('/entreprise/profile', [EntrepriseController::class, 'store'])->name('entreprise.store');

    // Create and store offers.
    Route::get('/offres/create', [OffreController::class, 'create'])->name('offres.create');
    Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');

    Route::get('/offres/{offre}/edit', [OffreController::class, 'edit'])->name('offres.edit');
    Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->name('offres.destroy');
    // Review and update received applications.
    Route::get('/entreprise/candidatures', [CandidatureController::class, 'index'])->name('entreprise.candidatures.index');
    Route::get('/entreprise/candidatures/{id}/cv', [CandidatureController::class, 'showCv'])->name('entreprise.candidatures.cv');
    Route::post('/candidatures/{id}/accept', [CandidatureController::class, 'accept'])->name('candidatures.accept');
    Route::post('/candidatures/{id}/refuse', [CandidatureController::class, 'refuse'])->name('candidatures.refuse');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    })->name('admin.dashboard');
});

// Show the offers list for connected users.
Route::middleware('auth')->get('/offres', [OffreController::class, 'index'])->name('offres.index');

require __DIR__.'/auth.php';
