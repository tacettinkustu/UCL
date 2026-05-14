<?php

namespace App\Domain\League\Services;

use App\Domain\League\DTO\PredictionData;
use App\Domain\League\Simulation\MatchSimulationStrategy;
use App\Models\Fixture;
use App\Models\Season;
use App\Models\Team;
use Illuminate\Support\Collection;

class PredictionService
{
    public function __construct(
        private readonly MatchSimulationStrategy $simulationStrategy,
        private readonly StandingsService $standingsService,
    ) {}

    /** @param Collection<int, Team> $teams
     * @param  Collection<int, Fixture>  $fixtures
     * @return Collection<int, PredictionData>
     */
    public function calculate(Season $season, Collection $teams, Collection $fixtures): Collection
    {
        if (! $this->isAvailable($season)) {
            return $teams
                ->map(fn (Team $team) => new PredictionData($team->id, $team->name, 0.0))
                ->values();
        }

        $completedFixtures = $fixtures->filter(fn (Fixture $fixture) => $fixture->result !== null);
        $remainingFixtures = $fixtures->reject(fn (Fixture $fixture) => $fixture->result !== null)->values();
        $iterations = (int) config('league.prediction_iterations', 500);
        $wins = array_fill_keys($teams->pluck('id')->all(), 0);

        for ($iteration = 0; $iteration < $iterations; $iteration++) {
            $table = $this->standingsService->buildTable($teams);

            foreach ($completedFixtures as $fixture) {
                $this->standingsService->applyResult(
                    $table,
                    $fixture->homeTeam,
                    $fixture->awayTeam,
                    $fixture->result->home_goals,
                    $fixture->result->away_goals,
                );
            }

            foreach ($remainingFixtures as $fixture) {
                $score = $this->simulationStrategy->simulate($fixture->homeTeam, $fixture->awayTeam);
                $this->standingsService->applyResult(
                    $table,
                    $fixture->homeTeam,
                    $fixture->awayTeam,
                    $score->homeGoals,
                    $score->awayGoals,
                );
            }

            $champion = $this->standingsService->rankTable($table)[0];
            $wins[$champion->teamId]++;
        }

        $predictions = $teams
            ->map(fn (Team $team) => new PredictionData(
                teamId: $team->id,
                teamName: $team->name,
                percentage: round(($wins[$team->id] / max($iterations, 1)) * 100, 1),
            ))
            ->values();

        return $this->normalize($predictions);
    }

    private function isAvailable(Season $season): bool
    {
        return $season->current_week >= 4 || $season->status->value === 'completed';
    }

    /** @param Collection<int, PredictionData> $predictions
     * @return Collection<int, PredictionData>
     */
    private function normalize(Collection $predictions): Collection
    {
        $sum = round($predictions->sum(fn (PredictionData $prediction) => $prediction->percentage), 1);
        $delta = round(100 - $sum, 1);

        if (abs($delta) < 0.1) {
            return $predictions;
        }

        $leader = $predictions->sortByDesc(fn (PredictionData $prediction) => $prediction->percentage)->first();

        return $predictions
            ->map(function (PredictionData $prediction) use ($leader, $delta) {
                if ($prediction->teamId !== $leader->teamId) {
                    return $prediction;
                }

                return new PredictionData(
                    teamId: $prediction->teamId,
                    teamName: $prediction->teamName,
                    percentage: round($prediction->percentage + $delta, 1),
                );
            })
            ->values();
    }
}
