<?php

namespace Database\Seeders;

use App\Domain\League\Services\TeamCatalogService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(TeamCatalogService::class)->ensureConfiguredTeams();
    }
}
