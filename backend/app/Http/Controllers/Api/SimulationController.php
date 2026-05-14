<?php

namespace App\Http\Controllers\Api;

use App\Domain\League\Services\SeasonSnapshotService;
use App\Domain\League\Services\SimulationService;
use App\Http\Controllers\Controller;
use App\Http\Resources\SeasonStateResource;

class SimulationController extends Controller
{
    public function playNextWeek(
        SimulationService $simulationService,
        SeasonSnapshotService $snapshotService,
    ): SeasonStateResource {
        $simulationService->playNextWeek();

        return new SeasonStateResource($snapshotService->current()->toArray());
    }

    public function playAll(
        SimulationService $simulationService,
        SeasonSnapshotService $snapshotService,
    ): SeasonStateResource {
        $simulationService->playAll();

        return new SeasonStateResource($snapshotService->current()->toArray());
    }
}
