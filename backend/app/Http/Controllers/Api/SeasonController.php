<?php

namespace App\Http\Controllers\Api;

use App\Domain\League\Services\SeasonSnapshotService;
use App\Http\Controllers\Controller;
use App\Http\Resources\SeasonStateResource;

class SeasonController extends Controller
{
    public function __invoke(SeasonSnapshotService $snapshotService): SeasonStateResource
    {
        return new SeasonStateResource($snapshotService->current()->toArray());
    }
}
