<?php

use App\Http\Controllers\Api\LicenseApiController;
use Illuminate\Support\Facades\Route;

Route::post('/licenses', [LicenseApiController::class, 'create']);
Route::post('/licenses/activate', [LicenseApiController::class, 'activate']);
Route::post('/licenses/validate', [LicenseApiController::class, 'validateLicense']);
Route::post('/licenses/revoke', [LicenseApiController::class, 'revoke']);
Route::post('/licenses/unrevoke', [LicenseApiController::class, 'unrevoke']);
Route::post('/licenses/reset', [LicenseApiController::class, 'reset']);
