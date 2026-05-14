<?php

namespace App\Domain\League\Contracts;

use App\Models\Season;

interface SeasonRepository
{
    public function getActive(): ?Season;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Season;

    public function save(Season $season): void;

    public function deleteAll(): void;
}
