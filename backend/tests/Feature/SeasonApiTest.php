<?php

namespace Tests\Feature;

use App\Models\Fixture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeasonApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_idle_season_state_before_generation(): void
    {
        $response = $this->getJson('/api/season');

        $response
            ->assertOk()
            ->assertJsonPath('hasSeason', false)
            ->assertJsonCount(4, 'teams')
            ->assertJsonPath('teams.0.name', 'Manchester City');
    }

    public function test_it_can_generate_play_edit_and_reset_a_season(): void
    {
        $generateResponse = $this->postJson('/api/fixtures/generate');

        $generateResponse
            ->assertOk()
            ->assertJsonPath('hasSeason', true)
            ->assertJsonPath('status', 'pending')
            ->assertJsonCount(6, 'fixtures')
            ->assertJsonCount(2, 'fixtures.0.matches');

        $playWeekResponse = $this->postJson('/api/simulation/play-next-week');

        $playWeekResponse
            ->assertOk()
            ->assertJsonPath('status', 'in_progress')
            ->assertJsonPath('currentWeek', 2)
            ->assertJsonCount(1, 'weekResults');

        $fixtureId = Fixture::query()->with('result')->firstOrFail()->id;

        $editResponse = $this->patchJson("/api/results/{$fixtureId}", [
            'homeGoals' => 3,
            'awayGoals' => 1,
        ]);

        $editResponse
            ->assertOk()
            ->assertJsonPath('weekResults.0.matches.0.result.homeGoals', 3)
            ->assertJsonPath('weekResults.0.matches.0.result.source', 'manual');

        $playAllResponse = $this->postJson('/api/simulation/play-all');

        $playAllResponse
            ->assertOk()
            ->assertJsonPath('seasonCompleted', true)
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('predictionAvailable', true)
            ->assertJsonCount(6, 'weekResults');

        $resetResponse = $this->postJson('/api/reset');

        $resetResponse
            ->assertOk()
            ->assertJsonPath('hasSeason', false)
            ->assertJsonCount(0, 'fixtures');
    }
}
