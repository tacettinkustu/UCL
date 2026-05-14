<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\League\Contracts\FixtureRepository;
use App\Domain\League\ValueObjects\MatchScore;
use App\Models\Fixture;
use App\Models\Season;
use Illuminate\Support\Collection;

class EloquentFixtureRepository implements FixtureRepository
{
    public function createBatch(Season $season, array $fixtures): Collection
    {
        $records = [];

        foreach ($fixtures as $fixture) {
            $records[] = Fixture::query()->create([
                'season_id' => $season->id,
                'week_number' => $fixture['week_number'],
                'match_number' => $fixture['match_number'],
                'home_team_id' => $fixture['home_team_id'],
                'away_team_id' => $fixture['away_team_id'],
            ]);
        }

        return collect($records);
    }

    public function allForSeason(Season $season): Collection
    {
        return Fixture::query()
            ->where('season_id', $season->id)
            ->with(['homeTeam', 'awayTeam', 'result', 'season'])
            ->orderBy('week_number')
            ->orderBy('match_number')
            ->get();
    }

    public function nextWeekFixtures(Season $season): Collection
    {
        $fixtures = $this->allForSeason($season);
        $nextWeek = $fixtures->first(fn (Fixture $fixture) => $fixture->result === null)?->week_number;

        if ($nextWeek === null) {
            return collect();
        }

        return $fixtures->where('week_number', $nextWeek)->values();
    }

    public function saveResult(Fixture $fixture, MatchScore $score): Fixture
    {
        $fixture->result()->updateOrCreate(
            [],
            [
                'home_goals' => $score->homeGoals,
                'away_goals' => $score->awayGoals,
                'source' => $score->source,
            ],
        );

        $fixture->forceFill(['played_at' => now()])->save();

        return $fixture->fresh(['homeTeam', 'awayTeam', 'result', 'season']);
    }
}
