<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\InfirmiereController;
use App\Http\Controllers\InfirmiereSpecialiteController;
use App\Http\Controllers\IndisponibiliteController;
use App\Http\Controllers\PlanningApiController;
use App\Http\Controllers\VisiteController;
use App\Http\Controllers\SoinController;

use App\Models\Patient;
use App\Models\Infirmiere;
use App\Models\Visite;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/equipe', function () {
    return view('equipe');
});

Route::get('/temoignages', function () {
    return view('temoignages');
});

Route::get('/mentions-legales', function () {
    return view('mentions-legales');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/test', function () {
    return 'Mon site LIEMIE fonctionne !';
});

// ========== PATIENTS ==========
Route::get('/patients', [PatientController::class, 'index']);
Route::get('/patients/create', [PatientController::class, 'create']);
Route::post('/patients', [PatientController::class, 'store']);
Route::get('/patients/{id}/edit', [PatientController::class, 'edit']);
Route::put('/patients/{id}', [PatientController::class, 'update']);
Route::delete('/patients/{id}', [PatientController::class, 'destroy']);

// ========== INFIRMIERES ==========
Route::get('/infirmieres', [InfirmiereController::class, 'index']);
Route::get('/infirmieres/create', [InfirmiereController::class, 'create']);
Route::post('/infirmieres', [InfirmiereController::class, 'store']);
Route::get('/infirmieres/{id}/edit', [InfirmiereController::class, 'edit']);
Route::put('/infirmieres/{id}', [InfirmiereController::class, 'update']);
Route::delete('/infirmieres/{id}', [InfirmiereController::class, 'destroy']);

// ========== VISITES (ADMIN) ==========
Route::get('/visites', [VisiteController::class, 'index']);
Route::get('/visites/create', [VisiteController::class, 'create']);
Route::post('/visites', [VisiteController::class, 'store']);
Route::get('/visites/{id}/edit', [VisiteController::class, 'edit']);
Route::put('/visites/{id}', [VisiteController::class, 'update']);
Route::delete('/visites/{id}', [VisiteController::class, 'destroy']);

// ========== SOINS ==========
Route::get('/soins', [SoinController::class, 'index']);
Route::get('/soins/create', [SoinController::class, 'create']);
Route::post('/soins', [SoinController::class, 'store']);
Route::get('/soins/{id}/edit', [SoinController::class, 'edit']);
Route::put('/soins/{id}', [SoinController::class, 'update']);
Route::delete('/soins/{id}', [SoinController::class, 'destroy']);

// ========== DASHBOARDS ==========
Route::get('/admin/dashboard', function () {
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Accès interdit');
    }

    return view('admin.dashboard', [
        'nbPatients' => Patient::count(),
        'nbInfirmieres' => Infirmiere::count(),
        'nbVisites' => Visite::count(),
    ]);
})->middleware('auth');

Route::get('/patient/dashboard', function () {
    return view('patient.dashboard');
})->middleware('auth');

Route::get('/infirmiere/dashboard', function () {
    return view('infirmiere.dashboard');
})->middleware('auth');

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($user->role === 'infirmiere') {
        return redirect('/infirmiere/dashboard');
    }

    return redirect('/patient/dashboard');
})->middleware(['auth'])->name('dashboard');

// ========== INFIRMIERE - MON PLANNING ==========
Route::middleware('auth')->group(function () {
    // Planning (Affichage du calendrier)
    Route::get('/infirmiere/planning', function () {
        return view('infirmiere.planning');
    })->name('infirmiere.planning');

    // API Planning (Récupération des visites en JSON)
    Route::get('/infirmiere/planning/api', [PlanningApiController::class, 'getVisites']);

    // Visites CRUD (Infirmière)
    Route::get('/infirmiere/visites/create', [VisiteController::class, 'create'])->name('infirmiere.visites.create');
    Route::post('/infirmiere/visites', [VisiteController::class, 'store'])->name('infirmiere.visites.store');
    Route::get('/infirmiere/visites/{id}/edit', [VisiteController::class, 'edit'])->name('infirmiere.visites.edit');
    Route::put('/infirmiere/visites/{id}', [VisiteController::class, 'update'])->name('infirmiere.visites.update');
    Route::delete('/infirmiere/visites/{id}', [VisiteController::class, 'destroy'])->name('infirmiere.visites.destroy');
});

// ========== INFIRMIERE - SPECIALITES ==========
Route::middleware('auth')->group(function () {
    Route::get('/infirmiere/specialites', [InfirmiereSpecialiteController::class, 'index'])->name('infirmiere.specialites.index');
    Route::post('/infirmiere/specialites', [InfirmiereSpecialiteController::class, 'update'])->name('infirmiere.specialites.update');
});

// ========== INFIRMIERE - INDISPONIBILITES ==========
Route::middleware('auth')->group(function () {
    Route::get('/infirmiere/indisponibilites', [IndisponibiliteController::class, 'index'])->name('infirmiere.indisponibilites.index');
    Route::post('/infirmiere/indisponibilites', [IndisponibiliteController::class, 'store'])->name('infirmiere.indisponibilites.store');
    Route::put('/infirmiere/indisponibilites/{id}', [IndisponibiliteController::class, 'update'])->name('infirmiere.indisponibilites.update');
    Route::delete('/infirmiere/indisponibilites/{id}', [IndisponibiliteController::class, 'destroy'])->name('infirmiere.indisponibilites.destroy');
});

require __DIR__.'/auth.php';