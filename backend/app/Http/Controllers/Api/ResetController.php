<?php

namespace App\Http\Controllers\Api;

use App\Domain\League\Services\SeasonManagerService;
use App\Domain\League\Services\SeasonSnapshotService;
use App\Http\Controllers\Controller;
use App\Http\Resources\SeasonStateResource;

class ResetController extends Controller
{
    public function __invoke(
        SeasonManagerService $seasonManagerService,
        SeasonSnapshotService $snapshotService,
    ): SeasonStateResource {
        $seasonManagerService->reset();

        return new SeasonStateResource($snapshotService->current()->toArray());
    }
}
