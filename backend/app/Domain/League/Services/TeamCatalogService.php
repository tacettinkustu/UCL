<?php

namespace App\Domain\League\Services;

use App\Domain\League\Contracts\TeamRepository;
use App\Models\Team;
use Illuminate\Support\Collection;

class TeamCatalogService
{
    public function __construct(private readonly TeamRepository $teamRepository) {}

    /** @return Collection<int, Team> */
    public function ensureConfiguredTeams(): Collection
    {
        /** @var array<int, array<string, mixed>> $definitions */
        $definitions = config('league.teams', []);

        return $this->teamRepository->syncCatalog($definitions);
    }
}
