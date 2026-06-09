<?php

use App\Http\Controllers\Api\V1\IntegrationController;
use App\Http\Controllers\Api\V1\PublicVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/openapi.yaml', fn () => response(
    file_get_contents(public_path('openapi.yaml')),
    200,
    ['Content-Type' => 'application/yaml; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']
));

Route::prefix('v1')->group(function () {
    Route::get('/verify/{uuid}', [PublicVerificationController::class, 'show'])
        ->middleware('throttle:public-verification')
        ->whereUuid('uuid');

    Route::middleware(['api.token', 'throttle:api-integration'])->group(function () {
        Route::get('/organizations', [IntegrationController::class, 'organizations']);
        Route::post('/organizations', [IntegrationController::class, 'createOrganization'])->middleware('api.token:organizations:write');

        Route::get('/drug-types', [IntegrationController::class, 'drugTypes']);
        Route::post('/drug-types', [IntegrationController::class, 'createDrugType'])->middleware('api.token:drug-types:write');

        Route::get('/licenses', [IntegrationController::class, 'licenses']);
        Route::post('/licenses', [IntegrationController::class, 'createLicense'])->middleware('api.token:licenses:write');

        Route::get('/batches', [IntegrationController::class, 'batches']);
        Route::post('/batches', [IntegrationController::class, 'createBatch'])->middleware('api.token:batches:write');
        Route::post('/batches/{batch}/units', [IntegrationController::class, 'generateUnits'])->middleware('api.token:units:write');

        Route::get('/units', [IntegrationController::class, 'units']);
        Route::get('/units/{uuid}', [IntegrationController::class, 'unit'])->whereUuid('uuid');
        Route::post('/units/{uuid}/dispense', [IntegrationController::class, 'dispenseUnit'])->middleware('api.token:transfers:write')->whereUuid('uuid');

        Route::get('/transfers', [IntegrationController::class, 'transfers']);
        Route::post('/transfers/pharmacy', [IntegrationController::class, 'createPharmacyTransfer'])->middleware('api.token:transfers:write');
        Route::post('/transfers/{transfer}/accept', [IntegrationController::class, 'acceptTransfer'])->middleware('api.token:transfers:write');
        Route::post('/transfers/{transfer}/reject', [IntegrationController::class, 'rejectTransfer'])->middleware('api.token:transfers:write');

        Route::get('/audit/activity', [IntegrationController::class, 'auditActivity'])->middleware('api.token:audit:read');
    });
});
