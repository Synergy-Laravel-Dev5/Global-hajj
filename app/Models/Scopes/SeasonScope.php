<?php

namespace App\Models\Scopes;

use App\Models\Season;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class SeasonScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // Do not apply scope recursively or if bypassed
        if ($model instanceof Season) {
            return;
        }

        $activeSeasonId = Season::activeId();
        if ($activeSeasonId !== null) {
            $builder->where($model->qualifyColumn('season_id'), $activeSeasonId);
        }
    }
}
