<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_person_room_allocations')) {
            return;
        }

        Schema::create('booking_person_room_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('booking_person_id')->constrained('booking_persons')->cascadeOnDelete();
            $table->string('location', 100)->nullable()->index();
            $table->string('hotel_name')->nullable();
            $table->string('room_number', 50)->nullable()->index();
            $table->string('room_group_id', 100)->nullable()->index();
            $table->string('room_type', 100)->nullable();
            $table->string('gender', 30)->nullable();
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_person_room_allocations');
    }
};
