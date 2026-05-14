<?php

namespace Tests\Unit;

use App\Domain\League\Services\RoundRobinFixtureService;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoundRobinFixtureServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_a_double_round_robin_fixture_list(): void
    {
        Team::query()->insert([
            ['name' => 'Liverpool', 'power' => 92, 'attack_rating' => 0.91, 'defense_rating' => 0.86, 'supporter_strength' => 88, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manchester City', 'power' => 94, 'attack_rating' => 0.93, 'defense_rating' => 0.89, 'supporter_strength' => 85, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chelsea', 'power' => 84, 'attack_rating' => 0.81, 'defense_rating' => 0.79, 'supporter_strength' => 82, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Arsenal', 'power' => 89, 'attack_rating' => 0.88, 'defense_rating' => 0.84, 'supporter_strength' => 86, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $fixtures = app(RoundRobinFixtureService::class)->build(Team::query()->orderBy('id')->get());

        $this->assertCount(12, $fixtures);
        $this->assertSame([2, 2, 2, 2, 2, 2], collect($fixtures)->groupBy('week_number')->map->count()->values()->all());

        $pairings = collect($fixtures)
            ->map(fn (array $fixture) => collect([$fixture['home_team_id'], $fixture['away_team_id']])->sort()->implode('-'))
            ->countBy();

        $this->assertTrue($pairings->every(fn (int $count) => $count === 2));
    }
}
