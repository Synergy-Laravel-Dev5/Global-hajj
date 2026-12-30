<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Operational tables strictly isolated per active Season.
     */
    protected array $scopedTables = [
        'bookings',
        'clients',
        'leads',
        'packages',
        'flights',
        'travel_routes',
        'training_sessions',
        'haji_groups',
        'travel_groups',
        'hajj_applications',
        'hotel_room_inventories',
        'hotel_sales',
        'hotel_clients',
        'transactions',
        'expense_transactions',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('seasons')) {
            Schema::create('seasons', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 50)->nullable()->unique();
                $table->string('hijri_year', 20)->nullable();
                $table->unsignedSmallInteger('gregorian_year')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(false)->index();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        foreach ($this->scopedTables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'season_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('season_id')->nullable()->after('id')->index();
                });
            }
        }

        // Seed a default active season if none exists, and backfill existing rows
        $defaultSeasonId = DB::table('seasons')->where('is_active', true)->whereNull('deleted_at')->value('id');
        if (!$defaultSeasonId) {
            $firstSeasonId = DB::table('seasons')->whereNull('deleted_at')->value('id');
            if ($firstSeasonId) {
                DB::table('seasons')->where('id', $firstSeasonId)->update(['is_active' => true]);
                $defaultSeasonId = $firstSeasonId;
            } else {
                $defaultSeasonId = DB::table('seasons')->insertGetId([
                    'name'           => 'Hajj 2027 (1448 AH)',
                    'code'           => 'HAJJ-2027',
                    'hijri_year'     => '1448',
                    'gregorian_year' => 2027,
                    'description'    => 'Default active season created automatically.',
                    'is_active'      => true,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }

        foreach ($this->scopedTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'season_id')) {
                DB::table($tableName)
                    ->whereNull('season_id')
                    ->update(['season_id' => $defaultSeasonId]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->scopedTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'season_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('season_id');
                });
            }
        }

        Schema::dropIfExists('seasons');
    }
};
