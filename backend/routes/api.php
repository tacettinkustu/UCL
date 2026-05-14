<?php

use App\Http\Controllers\Api\FixtureGenerationController;
use App\Http\Controllers\Api\ResetController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\SeasonController;
use App\Http\Controllers\Api\SimulationController;
use Illuminate\Support\Facades\Route;

Route::get('/season', SeasonController::class);
Route::post('/fixtures/generate', FixtureGenerationController::class);
Route::post('/simulation/play-next-week', [SimulationController::class, 'playNextWeek']);
Route::post('/simulation/play-all', [SimulationController::class, 'playAll']);
Route::patch('/results/{fixture}', ResultController::class);
Route::post('/reset', ResetController::class);
