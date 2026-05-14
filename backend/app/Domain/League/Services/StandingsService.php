<?php

namespace App\Domain\League\Services;

use App\Domain\League\DTO\StandingData;
use App\Domain\League\Support\StandingAccumulator;
use App\Models\Fixture;
use App\Models\Team;
use Illuminate\Support\Collection;

class StandingsService
{
    /** @param Collection<int, Team> $teams
     * @return array<int, StandingAccumulator>
     */
    public function buildTable(Collection $teams): array
    {
        $table = [];

        foreach ($teams as $team) {
            $table[$team->id] = StandingAccumulator::fromTeam($team);
        }

        return $table;
    }

    /** @param array<int, StandingAccumulator> $table */
    public function applyResult(array &$table, Team $homeTeam, Team $awayTeam, int $homeGoals, int $awayGoals): void
    {
        $table[$homeTeam->id]->record($homeGoals, $awayGoals);
        $table[$awayTeam->id]->record($awayGoals, $homeGoals);
    }

    /** @param array<int, StandingAccumulator> $table
     * @return array<int, StandingAccumulator>
     */
    public function rankTable(array $table): array
    {
        $ranked = array_values($table);

        usort($ranked, function (StandingAccumulator $left, StandingAccumulator $right): int {
            return [$right->points, $right->goalDifference(), $right->goalsFor, $left->teamName]
                <=>
                [$left->points, $left->goalDifference(), $left->goalsFor, $right->teamName];
        });

        return $ranked;
    }

    /** @param Collection<int, Team> $teams
     * @param  Collection<int, Fixture>  $fixtures
     * @return Collection<int, StandingData>
     */
    public function calculate(Collection $teams, Collection $fixtures): Collection
    {
        $table = $this->buildTable($teams);

        foreach ($fixtures as $fixture) {
            if (! $fixture->result) {
                continue;
            }

            $this->applyResult(
                $table,
                $fixture->homeTeam,
                $fixture->awayTeam,
                $fixture->result->home_goals,
                $fixture->result->away_goals,
            );
        }

        return collect($this->rankTable($table))
            ->map(fn (StandingAccumulator $standing) => $standing->toData())
            ->values();
    }
}
