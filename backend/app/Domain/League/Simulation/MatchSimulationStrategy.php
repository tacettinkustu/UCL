<?php

namespace App\Domain\League\Simulation;

use App\Domain\League\ValueObjects\MatchScore;
use App\Models\Team;

interface MatchSimulationStrategy
{
    public function simulate(Team $homeTeam, Team $awayTeam): MatchScore;
}
