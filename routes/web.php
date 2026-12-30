<?php
use App\Http\Controllers\ActiviteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProspectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Routes protégées du CRM
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('clients', ClientController::class);

    Route::post(
        '/prospects/{prospect}/convert',
        [ProspectController::class, 'convert']
    )->name('prospects.convert');

    Route::resource('prospects', ProspectController::class);
    /*
    |--------------------------------------------------------------------------
    | Gestion des activités commerciales
    |--------------------------------------------------------------------------
    */

    Route::get('/activites', [ActiviteController::class, 'index'])
        ->name('activites.index');

    Route::get('/activites/create', [ActiviteController::class, 'create'])
        ->name('activites.create');

    Route::post('/activites', [ActiviteController::class, 'store'])
        ->name('activites.store');

    Route::patch('/activites/{activite}/terminer', [ActiviteController::class, 'terminer'])
        ->name('activites.terminer');

    Route::patch('/activites/{activite}/annuler', [ActiviteController::class, 'annuler'])
        ->name('activites.annuler');
    Route::get('/rapports', [ReportsController::class, 'index'])
        ->name('rapports.index');

    Route::view('/parametres', 'parametres')
        ->name('parametres.index');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
