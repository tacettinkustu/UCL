<?php

namespace App\Http\Controllers\Api;

use App\Domain\League\Services\SeasonSnapshotService;
use App\Domain\League\Services\SimulationService;
use App\Domain\League\ValueObjects\MatchScore;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateResultRequest;
use App\Http\Resources\SeasonStateResource;
use App\Models\Fixture;

class ResultController extends Controller
{
    public function __invoke(
        UpdateResultRequest $request,
        Fixture $fixture,
        SimulationService $simulationService,
        SeasonSnapshotService $snapshotService,
    ): SeasonStateResource {
        $simulationService->updateFixtureResult(
            $fixture->loadMissing(['season', 'homeTeam', 'awayTeam', 'result']),
            new MatchScore(
                homeGoals: (int) $request->integer('homeGoals'),
                awayGoals: (int) $request->integer('awayGoals'),
                source: 'manual',
            ),
        );

        return new SeasonStateResource($snapshotService->current()->toArray());
    }
}
