<?php

use Illuminate\Support\Facades\Route;
use MyCompany\ZohoSync\Http\Controller\AuthController;
use MyCompany\ZohoSync\Http\Controller\ZohoSectionController;
use MyCompany\ZohoSync\Http\Controller\ZohoSyncController;

// Route::get('zoho/test', function () {
//     return response()->json(['message' => 'ZohoSync package is working!']);
// });
Route::middleware('web')->group(function () {
	Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
	Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
	Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
	Route::middleware(['auth.synczoho'])->group(function () {
	Route::get('zoho/test', [ZohoSyncController::class, 'index'])->name('zoho.view.form');
	Route::post('zoho/test', [ZohoSyncController::class, 'sync'])->name('zoho.sync');

	Route::prefix('zoho/sections')->group(function () {
		Route::get('/', [ZohoSectionController::class, 'index'])->name('zoho.sections.index');
		Route::get('/create', [ZohoSectionController::class, 'create'])->name('zoho.sections.create');
		Route::post('/store', [ZohoSectionController::class, 'store'])->name('zoho.sections.store');
		Route::post('/update/{id}', [ZohoSectionController::class, 'update'])->name('zoho.sections.update');
		Route::get('/edit/{id}', [ZohoSectionController::class, 'edit'])->name('zoho.sections.edit');
		Route::delete('/section/{id}', [ZohoSectionController::class, 'destroySection'])->name('zoho.sections.destroy');
		// Route::delete('/destroy-section/{id}', [ZohoSectionController::class, 'destroySection'])->name('zoho.sections.destroySection');
	});
	});
});
