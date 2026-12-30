<?php

namespace App\Models;

use App\Models\Scopes\SeasonScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Season extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'seasons';

    protected $fillable = [
        'name',
        'code',
        'hijri_year',
        'gregorian_year',
        'start_date',
        'end_date',
        'description',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'gregorian_year' => 'integer',
        'start_date'     => 'date',
        'end_date'       => 'date',
    ];

    /**
     * Per-request memoized cache for the active season.
     */
    protected static ?self $cachedActive = null;
    protected static bool $resolved = false;

    public static function active(): ?self
    {
        if (static::$resolved) {
            return static::$cachedActive;
        }

        static::$resolved = true;

        try {
            if (!Schema::hasTable('seasons')) {
                static::$cachedActive = null;
                return null;
            }

            static::$cachedActive = static::query()
                ->where('is_active', true)
                ->first();
        } catch (\Throwable $e) {
            static::$cachedActive = null;
        }

        return static::$cachedActive;
    }

    public static function activeId(): ?int
    {
        return static::active()?->id;
    }

    public static function clearCache(): void
    {
        static::$cachedActive = null;
        static::$resolved = false;
    }

    /**
     * Atomically mark this season as the sole active season across the entire system.
     */
    public function activate(): void
    {
        DB::transaction(function () {
            static::query()->update(['is_active' => false]);
            static::query()->where('id', $this->id)->update(['is_active' => true]);
        });

        $this->is_active = true;
        static::clearCache();
    }

    /**
     * Relationships using withoutGlobalScope so counts/views always reflect this specific season.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }

    public function hotelSales()
    {
        return $this->hasMany(HotelSale::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }

    public function expenseTransactions()
    {
        return $this->hasMany(ExpenseTransaction::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'season_id')->withoutGlobalScope(SeasonScope::class);
    }
}
