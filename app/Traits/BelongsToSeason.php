<?php

namespace App\Traits;

use App\Models\Scopes\SeasonScope;
use App\Models\Season;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToSeason
{
    protected static function bootBelongsToSeason(): void
    {
        static::addGlobalScope(new SeasonScope());

        static::creating(function ($model) {
            if (empty($model->season_id)) {
                $activeSeasonId = Season::activeId();
                if ($activeSeasonId !== null) {
                    $model->season_id = $activeSeasonId;
                }
            }
        });
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class, 'season_id');
    }

    public function scopeWithoutSeasonScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope(SeasonScope::class);
    }

    public function scopeForSeason(Builder $query, int $seasonId): Builder
    {
        return $query->withoutGlobalScope(SeasonScope::class)
            ->where($this->qualifyColumn('season_id'), $seasonId);
    }
}
