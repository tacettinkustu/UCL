<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\League\Contracts\TeamRepository;
use App\Models\Team;
use Illuminate\Support\Collection;

class EloquentTeamRepository implements TeamRepository
{
    public function allOrdered(): Collection
    {
        return Team::query()->orderByDesc('power')->orderBy('name')->get();
    }

    public function syncCatalog(array $definitions): Collection
    {
        foreach ($definitions as $definition) {
            Team::query()->updateOrCreate(
                ['name' => $definition['name']],
                [
                    'power' => $definition['power'],
                    'attack_rating' => $definition['attack_rating'],
                    'defense_rating' => $definition['defense_rating'],
                    'supporter_strength' => $definition['supporter_strength'],
                ],
            );
        }

        return $this->allOrdered();
    }
}
