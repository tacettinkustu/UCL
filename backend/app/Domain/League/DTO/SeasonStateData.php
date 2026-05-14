<?php

namespace App\Domain\League\DTO;

readonly class SeasonStateData
{
    /**
     * @param  list<array<string, mixed>>  $teams
     * @param  list<array<string, mixed>>  $fixtures
     * @param  list<array<string, mixed>>  $standings
     * @param  list<array<string, mixed>>  $predictions
     * @param  list<array<string, mixed>>  $weekResults
     */
    public function __construct(
        public bool $hasSeason,
        public ?int $seasonId,
        public string $status,
        public int $currentWeek,
        public int $totalWeeks,
        public bool $canPlayNextWeek,
        public bool $canPlayAll,
        public bool $seasonCompleted,
        public bool $predictionAvailable,
        public array $teams,
        public array $fixtures,
        public array $standings,
        public array $predictions,
        public array $weekResults,
    ) {}

    /** @return array{hasSeason: bool, seasonId: int|null, status: string, currentWeek: int, totalWeeks: int, canPlayNextWeek: bool, canPlayAll: bool, seasonCompleted: bool, predictionAvailable: bool, teams: list<array<string, mixed>>, fixtures: list<array<string, mixed>>, standings: list<array<string, mixed>>, predictions: list<array<string, mixed>>, weekResults: list<array<string, mixed>>} */
    public function toArray(): array
    {
        return [
            'hasSeason' => $this->hasSeason,
            'seasonId' => $this->seasonId,
            'status' => $this->status,
            'currentWeek' => $this->currentWeek,
            'totalWeeks' => $this->totalWeeks,
            'canPlayNextWeek' => $this->canPlayNextWeek,
            'canPlayAll' => $this->canPlayAll,
            'seasonCompleted' => $this->seasonCompleted,
            'predictionAvailable' => $this->predictionAvailable,
            'teams' => $this->teams,
            'fixtures' => $this->fixtures,
            'standings' => $this->standings,
            'predictions' => $this->predictions,
            'weekResults' => $this->weekResults,
        ];
    }
}
