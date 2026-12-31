<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hotel_room_inventories')) {
            return;
        }

        Schema::table('hotel_room_inventories', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_room_inventories', 'allotment_basis')) {
                $table->string('allotment_basis', 30)->nullable()->default('room')->after('batch_name');
            }
            if (!Schema::hasColumn('hotel_room_inventories', 'hijri_check_in')) {
                $table->string('hijri_check_in', 100)->nullable()->after('check_out');
            }
            if (!Schema::hasColumn('hotel_room_inventories', 'hijri_check_out')) {
                $table->string('hijri_check_out', 100)->nullable()->after('hijri_check_in');
            }
            if (!Schema::hasColumn('hotel_room_inventories', 'no_of_nights')) {
                $table->integer('no_of_nights')->nullable()->default(1)->after('hijri_check_out');
            }
            if (!Schema::hasColumn('hotel_room_inventories', 'total_cost')) {
                $table->decimal('total_cost', 15, 2)->nullable()->default(0)->after('selling_rate');
            }
            if (!Schema::hasColumn('hotel_room_inventories', 'total_selling')) {
                $table->decimal('total_selling', 15, 2)->nullable()->default(0)->after('total_cost');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('hotel_room_inventories')) {
            return;
        }

        Schema::table('hotel_room_inventories', function (Blueprint $table) {
            $columns = [
                'allotment_basis',
                'hijri_check_in',
                'hijri_check_out',
                'no_of_nights',
                'total_cost',
                'total_selling',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('hotel_room_inventories', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
