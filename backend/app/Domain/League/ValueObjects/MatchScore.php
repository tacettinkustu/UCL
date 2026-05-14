<?php

namespace App\Domain\League\ValueObjects;

readonly class MatchScore
{
    public function __construct(
        public int $homeGoals,
        public int $awayGoals,
        public string $source,
    ) {}

    /** @return array{homeGoals: int, awayGoals: int, source: string} */
    public function toArray(): array
    {
        return [
            'homeGoals' => $this->homeGoals,
            'awayGoals' => $this->awayGoals,
            'source' => $this->source,
        ];
    }
}
