<?php

namespace Tests\Unit;

use App\Domain\League\Services\PredictionService;
use App\Enums\SeasonStatus;
use App\Models\Fixture;
use App\Models\MatchResult;
use App\Models\Season;
use App\Models\Team;
use Tests\TestCase;

class PredictionServiceTest extends TestCase
{
    public function test_it_returns_a_certain_champion_when_no_matches_remain(): void
    {
        $season = new Season([
            'status' => SeasonStatus::Completed,
            'current_week' => 6,
            'total_weeks' => 6,
        ]);

        [$city, $arsenal, $liverpool, $chelsea] = $this->teams();

        $fixtures = collect([
            $this->fixture($city, $arsenal, 2, 0),
            $this->fixture($city, $liverpool, 2, 0),
            $this->fixture($city, $chelsea, 1, 0),
        ]);

        $predictions = app(PredictionService::class)->calculate(
            $season,
            collect([$city, $arsenal, $liverpool, $chelsea]),
            $fixtures,
        );

        $this->assertSame(100.0, $predictions->firstWhere('teamName', 'Manchester City')->percentage);
        $this->assertSame(0.0, $predictions->firstWhere('teamName', 'Arsenal')->percentage);
    }

    /** @return array<int, Team> */
    private function teams(): array
    {
        $city = new Team(['name' => 'Manchester City', 'power' => 94, 'attack_rating' => 0.93, 'defense_rating' => 0.89, 'supporter_strength' => 85]);
        $city->id = 1;
        $arsenal = new Team(['name' => 'Arsenal', 'power' => 89, 'attack_rating' => 0.88, 'defense_rating' => 0.84, 'supporter_strength' => 86]);
        $arsenal->id = 2;
        $liverpool = new Team(['name' => 'Liverpool', 'power' => 92, 'attack_rating' => 0.91, 'defense_rating' => 0.86, 'supporter_strength' => 88]);
        $liverpool->id = 3;
        $chelsea = new Team(['name' => 'Chelsea', 'power' => 84, 'attack_rating' => 0.81, 'defense_rating' => 0.79, 'supporter_strength' => 82]);
        $chelsea->id = 4;

        return [$city, $arsenal, $liverpool, $chelsea];
    }

    private function fixture(Team $home, Team $away, int $homeGoals, int $awayGoals): Fixture
    {
        $fixture = new Fixture(['week_number' => 1, 'match_number' => 1]);
        $fixture->setRelation('homeTeam', $home);
        $fixture->setRelation('awayTeam', $away);
        $fixture->setRelation('result', new MatchResult([
            'home_goals' => $homeGoals,
            'away_goals' => $awayGoals,
            'source' => 'manual',
        ]));

        return $fixture;
    }
}
