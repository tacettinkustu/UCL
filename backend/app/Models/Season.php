<?php

namespace App\Models;

use App\Enums\SeasonStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property SeasonStatus $status
 * @property int $current_week
 * @property int $total_weeks
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 */
class Season extends Model
{
    protected $fillable = [
        'name',
        'status',
        'current_week',
        'total_weeks',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SeasonStatus::class,
            'current_week' => 'integer',
            'total_weeks' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /** @return HasMany<Fixture, $this> */
    public function fixtures(): HasMany
    {
        return $this->hasMany(Fixture::class);
    }
}
