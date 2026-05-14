<?php

namespace App\Providers;

use App\Domain\League\Contracts\FixtureRepository;
use App\Domain\League\Contracts\SeasonRepository;
use App\Domain\League\Contracts\TeamRepository;
use App\Domain\League\Simulation\MatchSimulationStrategy;
use App\Domain\League\Simulation\StrengthWeightedMatchSimulationStrategy;
use App\Infrastructure\Persistence\Eloquent\EloquentFixtureRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentSeasonRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentTeamRepository;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TeamRepository::class, EloquentTeamRepository::class);
        $this->app->bind(SeasonRepository::class, EloquentSeasonRepository::class);
        $this->app->bind(FixtureRepository::class, EloquentFixtureRepository::class);
        $this->app->bind(MatchSimulationStrategy::class, StrengthWeightedMatchSimulationStrategy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
