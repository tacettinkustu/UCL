<?php

namespace App\Domain\League\ValueObjects;

use App\Models\Team;

readonly class TeamStrength
{
    public function __construct(
        public int $power,
        public float $attackRating,
        public float $defenseRating,
        public float $supporterStrength,
    ) {}

    public static function fromTeam(Team $team): self
    {
        return new self(
            power: $team->power,
            attackRating: $team->attack_rating,
            defenseRating: $team->defense_rating,
            supporterStrength: $team->supporter_strength,
        );
    }
}
