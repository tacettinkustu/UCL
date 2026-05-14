<?php

namespace Tests\Unit;

use App\Domain\League\Simulation\StrengthWeightedMatchSimulationStrategy;
use App\Models\Team;
use Tests\TestCase;

class StrengthWeightedMatchSimulationStrategyTest extends TestCase
{
    public function test_stronger_home_team_wins_more_often_than_weaker_team(): void
    {
        mt_srand(42);

        $strategy = app(StrengthWeightedMatchSimulationStrategy::class);
        $strong = new Team(['name' => 'Manchester City', 'power' => 94, 'attack_rating' => 0.93, 'defense_rating' => 0.89, 'supporter_strength' => 85]);
        $weak = new Team(['name' => 'Chelsea', 'power' => 84, 'attack_rating' => 0.81, 'defense_rating' => 0.79, 'supporter_strength' => 82]);

        $strongWins = 0;
        $weakWins = 0;

        for ($index = 0; $index < 250; $index++) {
            $score = $strategy->simulate($strong, $weak);

            if ($score->homeGoals > $score->awayGoals) {
                $strongWins++;
            } elseif ($score->awayGoals > $score->homeGoals) {
                $weakWins++;
            }
        }

        $this->assertGreaterThan($weakWins, $strongWins);
    }
}
