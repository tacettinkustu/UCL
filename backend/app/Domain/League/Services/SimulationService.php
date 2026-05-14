<?php

namespace App\Domain\League\Services;

use App\Domain\League\Contracts\FixtureRepository;
use App\Domain\League\Contracts\SeasonRepository;
use App\Domain\League\Simulation\MatchSimulationStrategy;
use App\Domain\League\ValueObjects\MatchScore;
use App\Enums\SeasonStatus;
use App\Exceptions\LeagueException;
use App\Models\Fixture;
use App\Models\Season;
use Illuminate\Support\Facades\DB;

class SimulationService
{
    public function __construct(
        private readonly SeasonRepository $seasonRepository,
        private readonly FixtureRepository $fixtureRepository,
        private readonly MatchSimulationStrategy $simulationStrategy,
    ) {}

    public function playNextWeek(): Season
    {
        return DB::transaction(function (): Season {
            $season = $this->getSeason();
            $fixtures = $this->fixtureRepository->nextWeekFixtures($season);

            if ($fixtures->isEmpty()) {
                throw new LeagueException('There are no remaining weeks to simulate.');
            }

            foreach ($fixtures as $fixture) {
                $this->fixtureRepository->saveResult(
                    $fixture,
                    $this->simulationStrategy->simulate($fixture->homeTeam, $fixture->awayTeam),
                );
            }

            return $this->refreshSeasonProgress($season);
        });
    }

    public function playAll(): Season
    {
        return DB::transaction(function (): Season {
            $season = $this->getSeason();
            $fixtures = $this->fixtureRepository->allForSeason($season);

            foreach ($fixtures as $fixture) {
                if ($fixture->result !== null) {
                    continue;
                }

                $this->fixtureRepository->saveResult(
                    $fixture,
                    $this->simulationStrategy->simulate($fixture->homeTeam, $fixture->awayTeam),
                );
            }

            return $this->refreshSeasonProgress($season);
        });
    }

    public function updateFixtureResult(Fixture $fixture, MatchScore $score): Season
    {
        return DB::transaction(function () use ($fixture, $score): Season {
            $updatedFixture = $this->fixtureRepository->saveResult($fixture, $score);
            $season = $updatedFixture->season;

            return $this->refreshSeasonProgress($season);
        });
    }

    private function getSeason(): Season
    {
        $season = $this->seasonRepository->getActive();

        if (! $season) {
            throw new LeagueException('Generate fixtures before starting the simulation.');
        }

        return $season;
    }

    private function refreshSeasonProgress(Season $season): Season
    {
        $fixtures = $this->fixtureRepository->allForSeason($season);
        $nextFixture = $fixtures->first(fn (Fixture $fixture) => $fixture->result === null);
        $playedFixtures = $fixtures->filter(fn (Fixture $fixture) => $fixture->result !== null);

        if ($playedFixtures->isEmpty()) {
            $season->status = SeasonStatus::Pending;
            $season->current_week = 1;
            $season->started_at = null;
            $season->completed_at = null;
        } elseif ($nextFixture === null) {
            $season->status = SeasonStatus::Completed;
            $season->current_week = $season->total_weeks;
            $season->started_at ??= now();
            $season->completed_at = now();
        } else {
            $season->status = SeasonStatus::InProgress;
            $season->current_week = $nextFixture->week_number;
            $season->started_at ??= now();
            $season->completed_at = null;
        }

        $this->seasonRepository->save($season);

        return $season->fresh();
    }
}
