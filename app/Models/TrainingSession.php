<?php

namespace App\Models;


use App\Traits\BelongsToSeason;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    use BelongsToSeason;
    protected $guarded = ['id'];

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_training_session');
    }
}
