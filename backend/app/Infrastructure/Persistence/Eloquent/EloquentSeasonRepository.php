<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\League\Contracts\SeasonRepository;
use App\Models\Season;

class EloquentSeasonRepository implements SeasonRepository
{
    public function getActive(): ?Season
    {
        return Season::query()->latest('id')->first();
    }

    public function create(array $attributes): Season
    {
        return Season::query()->create($attributes);
    }

    public function save(Season $season): void
    {
        $season->save();
    }

    public function deleteAll(): void
    {
        Season::query()->delete();
    }
}
