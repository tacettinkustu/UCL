<?php

namespace Tests\Unit;

use App\Domain\League\Services\StandingsService;
use App\Models\Fixture;
use App\Models\MatchResult;
use App\Models\Team;
use Tests\TestCase;

class StandingsServiceTest extends TestCase
{
    public function test_it_sorts_by_points_goal_difference_and_goals_for(): void
    {
        [$city, $arsenal, $liverpool] = $this->teams();

        $fixtures = collect([
            $this->fixture($city, $arsenal, 2, 0),
            $this->fixture($liverpool, $arsenal, 1, 0),
            $this->fixture($city, $liverpool, 1, 1),
        ]);

        $standings = app(StandingsService::class)->calculate(collect([$city, $arsenal, $liverpool]), $fixtures);

        $this->assertSame(['Manchester City', 'Liverpool', 'Arsenal'], $standings->pluck('teamName')->all());
        $this->assertSame(4, $standings->first()->points);
        $this->assertSame(2, $standings->first()->goalDifference);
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

        return [$city, $arsenal, $liverpool];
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
