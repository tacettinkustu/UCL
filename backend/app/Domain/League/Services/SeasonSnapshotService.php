<?php

namespace App\Domain\League\Services;

use App\Domain\League\Contracts\FixtureRepository;
use App\Domain\League\Contracts\SeasonRepository;
use App\Domain\League\Contracts\TeamRepository;
use App\Domain\League\DTO\FixtureData;
use App\Domain\League\DTO\SeasonStateData;
use App\Models\Fixture;
use App\Models\Team;
use Illuminate\Support\Collection;

class SeasonSnapshotService
{
    public function __construct(
        private readonly TeamCatalogService $teamCatalogService,
        private readonly TeamRepository $teamRepository,
        private readonly SeasonRepository $seasonRepository,
        private readonly FixtureRepository $fixtureRepository,
        private readonly StandingsService $standingsService,
        private readonly PredictionService $predictionService,
    ) {}

    public function current(): SeasonStateData
    {
        $this->teamCatalogService->ensureConfiguredTeams();
        $teams = $this->teamRepository->allOrdered();
        $season = $this->seasonRepository->getActive();

        if (! $season) {
            return new SeasonStateData(
                hasSeason: false,
                seasonId: null,
                status: 'idle',
                currentWeek: 1,
                totalWeeks: max((count($teams) - 1) * 2, 0),
                canPlayNextWeek: false,
                canPlayAll: false,
                seasonCompleted: false,
                predictionAvailable: false,
                teams: $teams->map(fn (Team $team) => $this->serializeTeam($team))->values()->all(),
                fixtures: [],
                standings: $this->standingsService->calculate($teams, collect())->map->toArray()->all(),
                predictions: $teams->map(fn (Team $team) => [
                    'teamId' => $team->id,
                    'teamName' => $team->name,
                    'percentage' => 0.0,
                ])->values()->all(),
                weekResults: [],
            );
        }

        $fixtures = $this->fixtureRepository->allForSeason($season);

        return new SeasonStateData(
            hasSeason: true,
            seasonId: $season->id,
            status: $season->status->value,
            currentWeek: $season->current_week,
            totalWeeks: $season->total_weeks,
            canPlayNextWeek: $fixtures->contains(fn (Fixture $fixture) => $fixture->result === null),
            canPlayAll: $fixtures->contains(fn (Fixture $fixture) => $fixture->result === null),
            seasonCompleted: $season->status->value === 'completed',
            predictionAvailable: $season->current_week >= 4 || $season->status->value === 'completed',
            teams: $teams->map(fn (Team $team) => $this->serializeTeam($team))->values()->all(),
            fixtures: $this->groupFixtures($fixtures),
            standings: $this->standingsService->calculate($teams, $fixtures)->map->toArray()->all(),
            predictions: $this->predictionService->calculate($season, $teams, $fixtures)->map->toArray()->all(),
            weekResults: $this->groupFixtures($fixtures->filter(fn (Fixture $fixture) => $fixture->result !== null)->values()),
        );
    }

    /** @param Collection<int, Fixture> $fixtures
     * @return list<array{weekNumber: int, matches: list<array<string, mixed>>}>
     */
    private function groupFixtures(Collection $fixtures): array
    {
        return $fixtures
            ->groupBy('week_number')
            ->map(fn (Collection $group, int $weekNumber) => [
                'weekNumber' => $weekNumber,
                'matches' => $group->map(fn (Fixture $fixture) => FixtureData::fromModel($fixture)->toArray())->values()->all(),
            ])
            ->values()
            ->all();
    }

    /** @return array{id: int, name: string, power: int, attackRating: float, defenseRating: float, supporterStrength: float} */
    private function serializeTeam(Team $team): array
    {
        return [
            'id' => $team->id,
            'name' => $team->name,
            'power' => $team->power,
            'attackRating' => $team->attack_rating,
            'defenseRating' => $team->defense_rating,
            'supporterStrength' => $team->supporter_strength,
        ];
    }
}
