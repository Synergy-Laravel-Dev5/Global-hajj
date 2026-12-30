<?php

namespace App\Models;


use App\Traits\BelongsToSeason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TravelRoute extends Model
{
    use BelongsToSeason;
    use SoftDeletes;

    protected $fillable = [
        'season_id',
        'name',
        'arrival_date',
        'arrival_time',
        'vehicle_id',
        'sharing_type',
        'status',
    ];

    public function getTitleAttribute()
    {
        return $this->name ?? ('Travel Route #' . $this->id);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function routes()
    {
        return $this->belongsToMany(Route::class, 'travel_route_routes');
    }
}
