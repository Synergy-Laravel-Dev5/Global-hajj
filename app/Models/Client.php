<?php

namespace App\Models;


use App\Traits\BelongsToSeason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use BelongsToSeason;
    use SoftDeletes;

    protected $fillable = [
        'season_id',
        'name',
        'company_name',
        'passport_number',
        'cnic',
        'phone',
        'type',
        'status',
        'package_id'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
