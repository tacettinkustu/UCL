<?php

namespace App\Domain\League\Services;

use App\Domain\League\Contracts\FixtureRepository;
use App\Domain\League\Contracts\SeasonRepository;
use App\Enums\SeasonStatus;
use App\Models\Season;
use Illuminate\Support\Facades\DB;

class SeasonManagerService
{
    public function __construct(
        private readonly TeamCatalogService $teamCatalogService,
        private readonly SeasonRepository $seasonRepository,
        private readonly FixtureRepository $fixtureRepository,
        private readonly RoundRobinFixtureService $fixtureService,
    ) {}

    public function generate(): Season
    {
        return DB::transaction(function (): Season {
            $teams = $this->teamCatalogService->ensureConfiguredTeams();
            $this->seasonRepository->deleteAll();

            $season = $this->seasonRepository->create([
                'name' => 'Insider One Champions League',
                'status' => SeasonStatus::Pending,
                'current_week' => 1,
                'total_weeks' => (count($teams) - 1) * 2,
            ]);

            $this->fixtureRepository->createBatch($season, $this->fixtureService->build($teams));

            return $season;
        });
    }

    public function reset(): void
    {
        DB::transaction(function (): void {
            $this->seasonRepository->deleteAll();
            $this->teamCatalogService->ensureConfiguredTeams();
        });
    }
}
