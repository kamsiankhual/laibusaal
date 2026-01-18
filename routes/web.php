<?php

use App\Http\Controllers\CitiesController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\DownloadsController;
use App\Http\Controllers\GendersController;
use App\Http\Controllers\leadsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegionsController;
use App\Http\Controllers\StatusesController;
use App\Http\Controllers\TownshipsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::resource('/countries',CountriesController::class);
    Route::delete('countriesbulkdeletes',[CountriesController::class,'bulkdeletes'])->name('countries.bulkdeletes');
    Route::get('/countries/{id}/changeStatus',[CountriesController::class,'changeStatus']);

    Route::resource('/cities',CitiesController::class);
    Route::delete('citiesbulkdeletes',[CitiesController::class,'bulkdeletes'])->name('cities.bulkdeletes');
    Route::get('/cities/{id}/changeStatus',[CitiesController::class,'changeStatus']);

    Route::get('/dashboards',[DashboardsController::class,'index'])->name('dashboards');

    Route::resource('/downloads',DownloadsController::class);

    Route::resource('/genders',GendersController::class);
    Route::delete('gendersbulkdeletes',[GendersController::class,'bulkdeletes'])->name('genders.bulkdeletes');
    Route::get('/genders/{id}/changeStatus',[GendersController::class,'changeStatus']);

    Route::resource('/leads',leadsController::class);
    Route::delete('leadsbulkdeletes',[leadsController::class,'bulkdeletes'])->name('leads.bulkdeletes');
    Route::post('/leads/pipeline/{id}',[leadsController::class,'convertToStudent'])->name('leads.pipeline');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/password', [ProfileController::class, 'editpassword'])->name('profile.password');
    Route::get('/profile/account', [ProfileController::class, 'deleteAccount'])->name('profile.account');
    Route::get('/profile/subscription', [ProfileController::class, 'subscription'])->name('profile.subscription');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/regions',RegionsController::class);
    Route::delete('regionsbulkdeletes',[RegionsController::class,'bulkdeletes'])->name('regions.bulkdeletes');
    Route::get('/regions/{id}/changeStatus',[RegionsController::class,'changeStatus']);

    Route::resource('/statuses',StatusesController::class);
    Route::delete('statusesbulkdeletes',[StatusesController::class,'bulkdeletes'])->name('statuses.bulkdeletes');

    Route::resource('/townships',TownshipsController::class);
    Route::delete('townshipsbulkdeletes',[TownshipsController::class,'bulkdeletes'])->name('townships.bulkdeletes');
    Route::get('/townships/{id}/changeStatus',[TownshipsController::class,'changeStatus']);


});

require __DIR__.'/auth.php';
