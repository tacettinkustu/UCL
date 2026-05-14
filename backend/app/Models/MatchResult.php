<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $fixture_id
 * @property int $home_goals
 * @property int $away_goals
 * @property string $source
 */
class MatchResult extends Model
{
    protected $fillable = [
        'fixture_id',
        'home_goals',
        'away_goals',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'home_goals' => 'integer',
            'away_goals' => 'integer',
        ];
    }

    /** @return BelongsTo<Fixture, $this> */
    public function fixture(): BelongsTo
    {
        return $this->belongsTo(Fixture::class);
    }
}
