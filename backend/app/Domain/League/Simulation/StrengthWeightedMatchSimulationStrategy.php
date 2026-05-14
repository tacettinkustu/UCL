<?php

namespace App\Domain\League\Simulation;

use App\Domain\League\ValueObjects\MatchScore;
use App\Domain\League\ValueObjects\TeamStrength;
use App\Models\Team;

class StrengthWeightedMatchSimulationStrategy implements MatchSimulationStrategy
{
    public function simulate(Team $homeTeam, Team $awayTeam): MatchScore
    {
        $homeStrength = TeamStrength::fromTeam($homeTeam);
        $awayStrength = TeamStrength::fromTeam($awayTeam);

        return new MatchScore(
            homeGoals: $this->sampleGoals($this->expectedGoals($homeStrength, $awayStrength, true)),
            awayGoals: $this->sampleGoals($this->expectedGoals($awayStrength, $homeStrength, false)),
            source: 'simulated',
        );
    }

    private function expectedGoals(TeamStrength $attacking, TeamStrength $defending, bool $isHome): float
    {
        $powerDelta = ($attacking->power - $defending->power) / 55;
        $qualityDelta = ($attacking->attackRating - $defending->defenseRating) * 0.8;
        $supporterImpact = ($attacking->supporterStrength - 50) / 200;
        $homeAdvantage = $isHome ? (float) config('league.simulation.home_advantage', 0.22) : 0.0;
        $variance = $this->randomFloat(-0.35, 0.35);

        return max(0.15, min(3.8, 1.15 + $powerDelta + $qualityDelta + $supporterImpact + $homeAdvantage + $variance));
    }

    private function sampleGoals(float $lambda): int
    {
        $maxGoals = (int) config('league.simulation.max_goals', 6);
        $roll = $this->randomFloat(0.0, 1.0);
        $probability = exp(-$lambda);
        $cumulative = $probability;

        for ($goals = 0; $goals <= $maxGoals; $goals++) {
            if ($roll <= $cumulative || $goals === $maxGoals) {
                return $goals;
            }

            $probability *= $lambda / ($goals + 1);
            $cumulative += $probability;
        }

        return $maxGoals;
    }

    private function randomFloat(float $min, float $max): float
    {
        return $min + (($max - $min) * (mt_rand() / mt_getrandmax()));
    }
}
