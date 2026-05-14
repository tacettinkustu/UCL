<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $season_id
 * @property int $week_number
 * @property int $match_number
 * @property int $home_team_id
 * @property int $away_team_id
 * @property Carbon|null $played_at
 * @property-read Season $season
 * @property-read Team $homeTeam
 * @property-read Team $awayTeam
 * @property-read MatchResult|null $result
 */
class Fixture extends Model
{
    protected $fillable = [
        'season_id',
        'week_number',
        'match_number',
        'home_team_id',
        'away_team_id',
        'played_at',
    ];

    protected function casts(): array
    {
        return [
            'week_number' => 'integer',
            'match_number' => 'integer',
            'played_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Season, $this> */
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    /** @return BelongsTo<Team, $this> */
    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    /** @return BelongsTo<Team, $this> */
    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    /** @return HasOne<MatchResult, $this> */
    public function result(): HasOne
    {
        return $this->hasOne(MatchResult::class);
    }
}
