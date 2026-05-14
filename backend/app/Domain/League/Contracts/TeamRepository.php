<?php

namespace App\Domain\League\Contracts;

use App\Models\Team;
use Illuminate\Support\Collection;

interface TeamRepository
{
    /** @return Collection<int, Team> */
    public function allOrdered(): Collection;

    /** @param array<int, array<string, mixed>> $definitions
     * @return Collection<int, Team>
     */
    public function syncCatalog(array $definitions): Collection;
}
