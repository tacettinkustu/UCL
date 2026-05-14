<?php

namespace App\Domain\League\DTO;

readonly class PredictionData
{
    public function __construct(
        public int $teamId,
        public string $teamName,
        public float $percentage,
    ) {}

    /** @return array{teamId: int, teamName: string, percentage: float} */
    public function toArray(): array
    {
        return [
            'teamId' => $this->teamId,
            'teamName' => $this->teamName,
            'percentage' => $this->percentage,
        ];
    }
}
