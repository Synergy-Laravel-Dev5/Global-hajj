<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'remarks')) {
                    $table->text('remarks')->nullable()->after('card_number');
                }
                if (!Schema::hasColumn('bookings', 'discount')) {
                    $table->decimal('discount', 15, 2)->nullable()->default(0)->after('other_charges');
                }
                if (!Schema::hasColumn('bookings', 'app_password')) {
                    $table->string('app_password')->nullable()->after('agreement_signature');
                }
                if (!Schema::hasColumn('bookings', 'app_password_plain')) {
                    $table->string('app_password_plain')->nullable()->after('app_password');
                }
                if (!Schema::hasColumn('bookings', 'app_last_login_at')) {
                    $table->timestamp('app_last_login_at')->nullable()->after('app_password_plain');
                }
            });
        }

        if (Schema::hasTable('booking_persons')) {
            Schema::table('booking_persons', function (Blueprint $table) {
                if (!Schema::hasColumn('booking_persons', 'hajj_id')) {
                    $table->string('hajj_id', 50)->nullable()->index()->after('booking_id');
                }
                if (!Schema::hasColumn('booking_persons', 'hb_number')) {
                    $table->string('hb_number', 50)->nullable()->index()->after('hajj_id');
                }
                if (!Schema::hasColumn('booking_persons', 'father_name')) {
                    $table->string('father_name')->nullable()->after('full_name');
                }
                if (!Schema::hasColumn('booking_persons', 'gender')) {
                    $table->string('gender', 20)->nullable()->after('father_name');
                }
                if (!Schema::hasColumn('booking_persons', 'surname')) {
                    $table->string('surname')->nullable()->after('gender');
                }
                if (!Schema::hasColumn('booking_persons', 'given_name')) {
                    $table->string('given_name')->nullable()->after('surname');
                }
                if (!Schema::hasColumn('booking_persons', 'dob')) {
                    $table->date('dob')->nullable()->after('given_name');
                }
                if (!Schema::hasColumn('booking_persons', 'date_of_issue')) {
                    $table->date('date_of_issue')->nullable()->after('passport_number');
                }
                if (!Schema::hasColumn('booking_persons', 'passport_issue_date')) {
                    $table->date('passport_issue_date')->nullable()->after('date_of_issue');
                }
                if (!Schema::hasColumn('booking_persons', 'passport_expiry_date')) {
                    $table->date('passport_expiry_date')->nullable()->after('passport_issue_date');
                }
                if (!Schema::hasColumn('booking_persons', 'photo')) {
                    $table->string('photo')->nullable()->after('phone');
                }
                if (!Schema::hasColumn('booking_persons', 'ticket_status')) {
                    $table->string('ticket_status', 50)->nullable()->default('on_ticket')->after('photo');
                }
                if (!Schema::hasColumn('booking_persons', 'passport_image')) {
                    $table->string('passport_image')->nullable()->after('ticket_status');
                }
                if (!Schema::hasColumn('booking_persons', 'room_number')) {
                    $table->string('room_number', 50)->nullable()->after('passport_image');
                }
                if (!Schema::hasColumn('booking_persons', 'room_group_id')) {
                    $table->string('room_group_id', 100)->nullable()->after('room_number');
                }
                if (!Schema::hasColumn('booking_persons', 'room_type')) {
                    $table->string('room_type', 100)->nullable()->after('room_group_id');
                }
                if (!Schema::hasColumn('booking_persons', 'hotel_name')) {
                    $table->string('hotel_name')->nullable()->after('room_type');
                }
                if (!Schema::hasColumn('booking_persons', 'location')) {
                    $table->string('location', 100)->nullable()->after('hotel_name');
                }
                if (!Schema::hasColumn('booking_persons', 'room_gender')) {
                    $table->string('room_gender', 30)->nullable()->after('location');
                }
            });
        }

        if (Schema::hasTable('booking_hotels')) {
            Schema::table('booking_hotels', function (Blueprint $table) {
                if (!Schema::hasColumn('booking_hotels', 'allotment_basis')) {
                    $table->string('allotment_basis', 30)->nullable()->default('room')->after('hotel_name');
                }
                if (!Schema::hasColumn('booking_hotels', 'hijri_check_in')) {
                    $table->string('hijri_check_in', 100)->nullable()->after('check_out');
                }
                if (!Schema::hasColumn('booking_hotels', 'hijri_check_out')) {
                    $table->string('hijri_check_out', 100)->nullable()->after('hijri_check_in');
                }
                if (!Schema::hasColumn('booking_hotels', 'room_number')) {
                    $table->string('room_number', 50)->nullable()->after('room_type');
                }
                if (!Schema::hasColumn('booking_hotels', 'gender')) {
                    $table->string('gender', 30)->nullable()->default('Any')->after('room_number');
                }
                if (!Schema::hasColumn('booking_hotels', 'meal_plan')) {
                    $table->string('meal_plan', 100)->nullable()->default('Half Board')->after('gender');
                }
                if (!Schema::hasColumn('booking_hotels', 'no_of_beds')) {
                    $table->integer('no_of_beds')->nullable()->default(0)->after('no_of_rooms');
                }
                if (!Schema::hasColumn('booking_hotels', 'rate_per_unit')) {
                    $table->decimal('rate_per_unit', 15, 2)->nullable()->default(0)->after('no_of_beds');
                }
                if (!Schema::hasColumn('booking_hotels', 'amount')) {
                    $table->decimal('amount', 15, 2)->nullable()->default(0)->after('rate_per_unit');
                }
                if (!Schema::hasColumn('booking_hotels', 'hotel_voucher')) {
                    $table->string('hotel_voucher')->nullable()->after('amount');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $cols = ['remarks', 'discount', 'app_password', 'app_password_plain', 'app_last_login_at'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('bookings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('booking_persons')) {
            Schema::table('booking_persons', function (Blueprint $table) {
                $cols = [
                    'hajj_id', 'hb_number', 'father_name', 'gender', 'surname', 'given_name', 'dob',
                    'date_of_issue', 'passport_issue_date', 'passport_expiry_date', 'photo',
                    'ticket_status', 'passport_image', 'room_number', 'room_group_id', 'room_type',
                    'hotel_name', 'location', 'room_gender',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('booking_persons', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('booking_hotels')) {
            Schema::table('booking_hotels', function (Blueprint $table) {
                $cols = [
                    'allotment_basis', 'hijri_check_in', 'hijri_check_out', 'room_number',
                    'gender', 'meal_plan', 'no_of_beds', 'rate_per_unit', 'amount', 'hotel_voucher',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('booking_hotels', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
