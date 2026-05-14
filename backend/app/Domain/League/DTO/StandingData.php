<?php

namespace App\Domain\League\DTO;

readonly class StandingData
{
    public function __construct(
        public int $teamId,
        public string $teamName,
        public int $played,
        public int $wins,
        public int $draws,
        public int $losses,
        public int $goalsFor,
        public int $goalsAgainst,
        public int $goalDifference,
        public int $points,
    ) {}

    /** @return array{teamId: int, teamName: string, played: int, wins: int, draws: int, losses: int, goalsFor: int, goalsAgainst: int, goalDifference: int, points: int} */
    public function toArray(): array
    {
        return [
            'teamId' => $this->teamId,
            'teamName' => $this->teamName,
            'played' => $this->played,
            'wins' => $this->wins,
            'draws' => $this->draws,
            'losses' => $this->losses,
            'goalsFor' => $this->goalsFor,
            'goalsAgainst' => $this->goalsAgainst,
            'goalDifference' => $this->goalDifference,
            'points' => $this->points,
        ];
    }
}
