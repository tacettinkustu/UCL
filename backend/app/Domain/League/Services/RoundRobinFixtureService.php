<?php

namespace App\Domain\League\Services;

use App\Models\Team;
use Illuminate\Support\Collection;

class RoundRobinFixtureService
{
    /** @param Collection<int, Team> $teams
     * @return array<int, array<string, int>>
     */
    public function build(Collection $teams): array
    {
        $teamIds = $teams->pluck('id')->values()->all();
        $teamCount = count($teamIds);
        $rounds = $teamCount - 1;
        $matchesPerRound = intdiv($teamCount, 2);
        $rotation = $teamIds;
        $fixtures = [];

        for ($round = 0; $round < $rounds; $round++) {
            for ($matchIndex = 0; $matchIndex < $matchesPerRound; $matchIndex++) {
                $homeTeamId = $rotation[$matchIndex];
                $awayTeamId = $rotation[$teamCount - 1 - $matchIndex];

                if (($round + $matchIndex) % 2 === 1) {
                    [$homeTeamId, $awayTeamId] = [$awayTeamId, $homeTeamId];
                }

                $fixtures[] = [
                    'week_number' => $round + 1,
                    'match_number' => $matchIndex + 1,
                    'home_team_id' => $homeTeamId,
                    'away_team_id' => $awayTeamId,
                ];
            }

            $rotation = $this->rotate($rotation);
        }

        foreach ($fixtures as $fixture) {
            if ($fixture['week_number'] > $rounds) {
                continue;
            }

            $fixtures[] = [
                'week_number' => $fixture['week_number'] + $rounds,
                'match_number' => $fixture['match_number'],
                'home_team_id' => $fixture['away_team_id'],
                'away_team_id' => $fixture['home_team_id'],
            ];
        }

        return $fixtures;
    }

    /** @param array<int, int> $rotation
     * @return array<int, int>
     */
    private function rotate(array $rotation): array
    {
        $fixed = $rotation[0];
        $movable = array_slice($rotation, 1);
        $last = array_pop($movable);
        array_unshift($movable, $last);

        return array_merge([$fixed], $movable);
    }
}
