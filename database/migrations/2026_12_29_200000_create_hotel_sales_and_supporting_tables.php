<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('supplier_code', 50)->nullable()->unique();
                $table->string('name');
                $table->string('contact_person')->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('mobile', 50)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('service_type', 100)->nullable();
                $table->string('country', 100)->nullable();
                $table->string('city', 100)->nullable();
                $table->text('address')->nullable();
                $table->string('tax_number', 100)->nullable();
                $table->string('commercial_reg_no', 100)->nullable();
                $table->string('currency', 10)->default('SAR');
                $table->decimal('opening_balance', 15, 2)->default(0);
                $table->string('bank_name')->nullable();
                $table->string('bank_account_title')->nullable();
                $table->string('bank_account_number', 100)->nullable();
                $table->string('bank_iban', 100)->nullable();
                $table->string('status', 30)->default('active');
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hotel_clients')) {
            Schema::create('hotel_clients', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('company_name')->nullable();
                $table->string('contact', 100)->nullable();
                $table->string('phone', 100)->nullable();
                $table->text('notes')->nullable();
                $table->string('status', 30)->default('active');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('room_types')) {
            Schema::create('room_types', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150)->unique();
                $table->string('code', 100)->nullable();
                $table->integer('capacity')->default(1);
                $table->text('description')->nullable();
                $table->string('status', 30)->default('active');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hotel_sales')) {
            Schema::create('hotel_sales', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_number')->unique();
                $table->string('reservation_title')->nullable();
                $table->string('sale_for', 40)->default('hotel_client');
                $table->unsignedBigInteger('supplier_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->unsignedBigInteger('hotel_client_id')->nullable()->index();
                $table->unsignedBigInteger('client_id')->nullable()->index();
                $table->unsignedBigInteger('booking_id')->nullable()->index();
                $table->string('customer_name');
                $table->string('attn')->nullable();
                $table->string('contact')->nullable();
                $table->date('invoice_date')->nullable();
                $table->string('currency', 10)->default('SAR');
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->decimal('till_received', 15, 2)->default(0);
                $table->decimal('balance_remaining', 15, 2)->default(0);
                $table->text('terms_conditions')->nullable();
                $table->text('cancellation_policy')->nullable();
                $table->text('payment_procedure')->nullable();
                $table->string('ceo_name')->nullable();
                $table->string('ceo_title')->nullable();
                $table->string('status', 40)->default('confirmed');
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('hotel_sale_items')) {
            Schema::create('hotel_sale_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('hotel_sale_id')->constrained('hotel_sales')->cascadeOnDelete();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->string('hotel_name');
                $table->string('allotment_basis', 30)->default('room');
                $table->string('room_type')->nullable();
                $table->integer('quantity')->default(1);
                $table->integer('male_beds')->default(0);
                $table->integer('female_beds')->default(0);
                $table->string('meal_plan', 100)->nullable();
                $table->date('check_in')->nullable();
                $table->date('check_out')->nullable();
                $table->string('hijri_check_in', 100)->nullable();
                $table->string('hijri_check_out', 100)->nullable();
                $table->integer('no_of_nights')->default(1);
                $table->decimal('rate_per_unit', 15, 2)->default(0);
                $table->decimal('amount', 15, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_sale_items');
        Schema::dropIfExists('hotel_sales');
        Schema::dropIfExists('room_types');
        Schema::dropIfExists('hotel_clients');
        Schema::dropIfExists('suppliers');
    }
};
