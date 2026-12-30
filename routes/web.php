
<?php

use App\Http\Controllers\CompagnieAerienneController;
use App\Http\Controllers\VolController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('vols.index');
});



Route::get('/compagnies/export-pdf',
    [CompagnieAerienneController::class, 'exportPDF']
)->name('compagnies.pdf');

Route::get('/vols/export-pdf',
    [VolController::class, 'exportPDF']
)->name('vols.pdf');

Route::get('/compagnies/{compagnie}/fiche-pdf',
    [CompagnieAerienneController::class, 'fichePDF']
)->name('compagnies.fiche-pdf');



Route::get('/compagnies', [CompagnieAerienneController::class, 'index'])
    ->name('compagnies.index');

Route::get('/compagnies/create', [CompagnieAerienneController::class, 'create'])
    ->name('compagnies.create');

Route::post('/compagnies', [CompagnieAerienneController::class, 'store'])
    ->name('compagnies.store');

Route::get('/compagnies/{compagnie}/edit', [CompagnieAerienneController::class, 'edit'])
    ->name('compagnies.edit');

Route::put('/compagnies/{compagnie}', [CompagnieAerienneController::class, 'update'])
    ->name('compagnies.update');

Route::delete('/compagnies/{compagnie}', [CompagnieAerienneController::class, 'destroy'])
    ->name('compagnies.destroy');

 

Route::get('/vols', [VolController::class, 'index'])
    ->name('vols.index');

Route::get('/vols/create', [VolController::class, 'create'])
    ->name('vols.create');

Route::post('/vols', [VolController::class, 'store'])
    ->name('vols.store');

Route::get('/vols/{vol}/edit', [VolController::class, 'edit'])
    ->name('vols.edit');

Route::put('/vols/{vol}', [VolController::class, 'update'])
    ->name('vols.update');

Route::delete('/vols/{vol}', [VolController::class, 'destroy'])
    ->name('vols.destroy');
