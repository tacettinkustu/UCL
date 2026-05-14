<?php

namespace App\Domain\League\Support;

use App\Domain\League\DTO\StandingData;
use App\Models\Team;

class StandingAccumulator
{
    public function __construct(
        public readonly int $teamId,
        public readonly string $teamName,
        public int $played = 0,
        public int $wins = 0,
        public int $draws = 0,
        public int $losses = 0,
        public int $goalsFor = 0,
        public int $goalsAgainst = 0,
        public int $points = 0,
    ) {}

    public static function fromTeam(Team $team): self
    {
        return new self(teamId: $team->id, teamName: $team->name);
    }

    public function record(int $scored, int $conceded): void
    {
        $this->played++;
        $this->goalsFor += $scored;
        $this->goalsAgainst += $conceded;

        if ($scored > $conceded) {
            $this->wins++;
            $this->points += 3;

            return;
        }

        if ($scored === $conceded) {
            $this->draws++;
            $this->points++;

            return;
        }

        $this->losses++;
    }

    public function goalDifference(): int
    {
        return $this->goalsFor - $this->goalsAgainst;
    }

    public function toData(): StandingData
    {
        return new StandingData(
            teamId: $this->teamId,
            teamName: $this->teamName,
            played: $this->played,
            wins: $this->wins,
            draws: $this->draws,
            losses: $this->losses,
            goalsFor: $this->goalsFor,
            goalsAgainst: $this->goalsAgainst,
            goalDifference: $this->goalDifference(),
            points: $this->points,
        );
    }
}
