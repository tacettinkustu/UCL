<?php

namespace App\Domain\League\Contracts;

use App\Domain\League\ValueObjects\MatchScore;
use App\Models\Fixture;
use App\Models\Season;
use Illuminate\Support\Collection;

interface FixtureRepository
{
    /** @param array<int, array<string, int>> $fixtures
     * @return Collection<int, Fixture>
     */
    public function createBatch(Season $season, array $fixtures): Collection;

    /** @return Collection<int, Fixture> */
    public function allForSeason(Season $season): Collection;

    /** @return Collection<int, Fixture> */
    public function nextWeekFixtures(Season $season): Collection;

    public function saveResult(Fixture $fixture, MatchScore $score): Fixture;
}
