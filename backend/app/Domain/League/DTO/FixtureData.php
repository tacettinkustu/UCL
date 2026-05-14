<?php

namespace App\Domain\League\DTO;

use App\Models\Fixture;

readonly class FixtureData
{
    /**
     * @param  array{id: int, name: string}  $homeTeam
     * @param  array{id: int, name: string}  $awayTeam
     * @param  array{homeGoals: int, awayGoals: int, source: string}|null  $result
     */
    public function __construct(
        public int $id,
        public int $weekNumber,
        public int $matchNumber,
        public array $homeTeam,
        public array $awayTeam,
        public ?array $result,
        public bool $isPlayed,
        public ?string $playedAt,
        public bool $isEditable,
    ) {}

    public static function fromModel(Fixture $fixture): self
    {
        $result = $fixture->result;

        return new self(
            id: $fixture->id,
            weekNumber: $fixture->week_number,
            matchNumber: $fixture->match_number,
            homeTeam: [
                'id' => $fixture->homeTeam->id,
                'name' => $fixture->homeTeam->name,
            ],
            awayTeam: [
                'id' => $fixture->awayTeam->id,
                'name' => $fixture->awayTeam->name,
            ],
            result: $result ? [
                'homeGoals' => $result->home_goals,
                'awayGoals' => $result->away_goals,
                'source' => $result->source,
            ] : null,
            isPlayed: $result !== null,
            playedAt: $fixture->played_at?->toIso8601String(),
            isEditable: $result !== null,
        );
    }

    /** @return array{id: int, weekNumber: int, matchNumber: int, homeTeam: array{id: int, name: string}, awayTeam: array{id: int, name: string}, result: array{homeGoals: int, awayGoals: int, source: string}|null, isPlayed: bool, playedAt: string|null, isEditable: bool} */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'weekNumber' => $this->weekNumber,
            'matchNumber' => $this->matchNumber,
            'homeTeam' => $this->homeTeam,
            'awayTeam' => $this->awayTeam,
            'result' => $this->result,
            'isPlayed' => $this->isPlayed,
            'playedAt' => $this->playedAt,
            'isEditable' => $this->isEditable,
        ];
    }
}
