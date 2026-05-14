<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property int $power
 * @property float $attack_rating
 * @property float $defense_rating
 * @property float $supporter_strength
 */
class Team extends Model
{
    protected $fillable = [
        'name',
        'power',
        'attack_rating',
        'defense_rating',
        'supporter_strength',
    ];

    protected function casts(): array
    {
        return [
            'power' => 'integer',
            'attack_rating' => 'float',
            'defense_rating' => 'float',
            'supporter_strength' => 'float',
        ];
    }

    /** @return HasMany<Fixture, $this> */
    public function homeFixtures(): HasMany
    {
        return $this->hasMany(Fixture::class, 'home_team_id');
    }

    /** @return HasMany<Fixture, $this> */
    public function awayFixtures(): HasMany
    {
        return $this->hasMany(Fixture::class, 'away_team_id');
    }
}
