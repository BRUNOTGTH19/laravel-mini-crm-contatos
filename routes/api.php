<?php

use App\Infrastructure\Contacts\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::apiResource('contacts', ContactController::class);

Route::post('contacts/{id}/process-score', [ContactController::class, 'processScore']);
