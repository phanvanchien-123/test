<?php

use Illuminate\Support\Facades\Route;
use MyCompany\ZohoSync\Http\Controller\webhook\DeleteController;
use MyCompany\ZohoSync\Http\Controller\webhook\InsertController;
use MyCompany\ZohoSync\Http\Controller\webhook\UpdateController;
use MyCompany\ZohoSync\Http\Controller\ZohoSyncController;


Route::middleware('api')->prefix('api/webhook')->group(function () {
	Route::post('/forms/insert', [InsertController::class, 'index']);
	Route::post('/forms/update', [UpdateController::class, 'index']);
	Route::post('/forms/delete', [DeleteController::class, 'index']);
});
