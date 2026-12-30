<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Seasons
            ['name' => 'season_view', 'guard_name' => 'web', 'group_name' => 'Season'],
            ['name' => 'season_create', 'guard_name' => 'web', 'group_name' => 'Season'],
            ['name' => 'season_edit', 'guard_name' => 'web', 'group_name' => 'Season'],
            ['name' => 'season_activate', 'guard_name' => 'web', 'group_name' => 'Season'],
            ['name' => 'season_trash', 'guard_name' => 'web', 'group_name' => 'Season'],

            // User Management
            ['name' => 'user_view', 'guard_name' => 'web', 'group_name' => 'User'],
            ['name' => 'user_create', 'guard_name' => 'web', 'group_name' => 'User'],
            ['name' => 'user_edit', 'guard_name' => 'web', 'group_name' => 'User'],
            ['name' => 'user_trash', 'guard_name' => 'web', 'group_name' => 'User'],
            ['name' => 'user_trash_view', 'guard_name' => 'web', 'group_name' => 'User'],
            ['name' => 'user_restore', 'guard_name' => 'web', 'group_name' => 'User'],

            ['name' => 'role_view', 'guard_name' => 'web', 'group_name' => 'Role'],
            ['name' => 'role_create', 'guard_name' => 'web', 'group_name' => 'Role'],
            ['name' => 'role_edit', 'guard_name' => 'web', 'group_name' => 'Role'],
            ['name' => 'role_trash', 'guard_name' => 'web', 'group_name' => 'Role'],
            ['name' => 'role_trash_view', 'guard_name' => 'web', 'group_name' => 'Role'],
            ['name' => 'role_restore', 'guard_name' => 'web', 'group_name' => 'Role'],

            ['name' => 'user_activity_view', 'guard_name' => 'web', 'group_name' => 'User Activity'],

            // Leads
            ['name' => 'lead_view', 'guard_name' => 'web', 'group_name' => 'Lead'],
            ['name' => 'lead_create', 'guard_name' => 'web', 'group_name' => 'Lead'],
            ['name' => 'lead_show', 'guard_name' => 'web', 'group_name' => 'Lead'],
            ['name' => 'lead_edit', 'guard_name' => 'web', 'group_name' => 'Lead'],
            ['name' => 'lead_trash', 'guard_name' => 'web', 'group_name' => 'Lead'],
            ['name' => 'lead_trash_view', 'guard_name' => 'web', 'group_name' => 'Lead'],
            ['name' => 'lead_followup', 'guard_name' => 'web', 'group_name' => 'Lead'],

            // Clients
            ['name' => 'client_view', 'guard_name' => 'web', 'group_name' => 'Client'],
            ['name' => 'client_create', 'guard_name' => 'web', 'group_name' => 'Client'],
            ['name' => 'client_edit', 'guard_name' => 'web', 'group_name' => 'Client'],
            ['name' => 'client_trash', 'guard_name' => 'web', 'group_name' => 'Client'],
            ['name' => 'client_trash_view', 'guard_name' => 'web', 'group_name' => 'Client'],
            ['name' => 'client_restore', 'guard_name' => 'web', 'group_name' => 'Client'],

            // Companies
            ['name' => 'company_view', 'guard_name' => 'web', 'group_name' => 'Company'],
            ['name' => 'company_create', 'guard_name' => 'web', 'group_name' => 'Company'],
            ['name' => 'company_show', 'guard_name' => 'web', 'group_name' => 'Company'],
            ['name' => 'company_edit', 'guard_name' => 'web', 'group_name' => 'Company'],
            ['name' => 'company_trash', 'guard_name' => 'web', 'group_name' => 'Company'],
            ['name' => 'company_trash_view', 'guard_name' => 'web', 'group_name' => 'Company'],
            ['name' => 'company_restore', 'guard_name' => 'web', 'group_name' => 'Company'],

            // Suppliers
            ['name' => 'supplier_view', 'guard_name' => 'web', 'group_name' => 'Supplier'],
            ['name' => 'supplier_create', 'guard_name' => 'web', 'group_name' => 'Supplier'],
            ['name' => 'supplier_show', 'guard_name' => 'web', 'group_name' => 'Supplier'],
            ['name' => 'supplier_edit', 'guard_name' => 'web', 'group_name' => 'Supplier'],
            ['name' => 'supplier_trash', 'guard_name' => 'web', 'group_name' => 'Supplier'],
            ['name' => 'supplier_trash_view', 'guard_name' => 'web', 'group_name' => 'Supplier'],
            ['name' => 'supplier_restore', 'guard_name' => 'web', 'group_name' => 'Supplier'],

            // Packages
            ['name' => 'package_view', 'guard_name' => 'web', 'group_name' => 'Package'],
            ['name' => 'package_create', 'guard_name' => 'web', 'group_name' => 'Package'],
            ['name' => 'package_show', 'guard_name' => 'web', 'group_name' => 'Package'],
            ['name' => 'package_edit', 'guard_name' => 'web', 'group_name' => 'Package'],
            ['name' => 'package_trash', 'guard_name' => 'web', 'group_name' => 'Package'],
            ['name' => 'package_trash_view', 'guard_name' => 'web', 'group_name' => 'Package'],
            ['name' => 'package_restore', 'guard_name' => 'web', 'group_name' => 'Package'],

            // Hotels
            ['name' => 'hotel_view', 'guard_name' => 'web', 'group_name' => 'Hotel'],
            ['name' => 'hotel_create', 'guard_name' => 'web', 'group_name' => 'Hotel'],
            ['name' => 'hotel_edit', 'guard_name' => 'web', 'group_name' => 'Hotel'],
            ['name' => 'hotel_trash', 'guard_name' => 'web', 'group_name' => 'Hotel'],
            ['name' => 'hotel_trash_view', 'guard_name' => 'web', 'group_name' => 'Hotel'],
            ['name' => 'hotel_restore', 'guard_name' => 'web', 'group_name' => 'Hotel'],

            // Room Types
            ['name' => 'room_type_view', 'guard_name' => 'web', 'group_name' => 'Room Type'],
            ['name' => 'room_type_create', 'guard_name' => 'web', 'group_name' => 'Room Type'],
            ['name' => 'room_type_edit', 'guard_name' => 'web', 'group_name' => 'Room Type'],
            ['name' => 'room_type_trash', 'guard_name' => 'web', 'group_name' => 'Room Type'],
            ['name' => 'room_type_trash_view', 'guard_name' => 'web', 'group_name' => 'Room Type'],
            ['name' => 'room_type_restore', 'guard_name' => 'web', 'group_name' => 'Room Type'],

            // Room Inventory & Hotel Sales
            ['name' => 'room_inventory_view', 'guard_name' => 'web', 'group_name' => 'Room Inventory'],
            ['name' => 'room_inventory_create', 'guard_name' => 'web', 'group_name' => 'Room Inventory'],
            ['name' => 'room_inventory_edit', 'guard_name' => 'web', 'group_name' => 'Room Inventory'],
            ['name' => 'room_inventory_trash', 'guard_name' => 'web', 'group_name' => 'Room Inventory'],

            ['name' => 'hotel_sale_view', 'guard_name' => 'web', 'group_name' => 'Hotel Sale'],
            ['name' => 'hotel_sale_create', 'guard_name' => 'web', 'group_name' => 'Hotel Sale'],
            ['name' => 'hotel_sale_show', 'guard_name' => 'web', 'group_name' => 'Hotel Sale'],
            ['name' => 'hotel_sale_edit', 'guard_name' => 'web', 'group_name' => 'Hotel Sale'],
            ['name' => 'hotel_sale_trash', 'guard_name' => 'web', 'group_name' => 'Hotel Sale'],

            // Flights, Routes, Travel Routes, Trains, Vehicles, Airlines, Training Sessions
            ['name' => 'flight_view', 'guard_name' => 'web', 'group_name' => 'Flight'],
            ['name' => 'flight_create', 'guard_name' => 'web', 'group_name' => 'Flight'],
            ['name' => 'flight_edit', 'guard_name' => 'web', 'group_name' => 'Flight'],
            ['name' => 'flight_trash', 'guard_name' => 'web', 'group_name' => 'Flight'],
            ['name' => 'flight_trash_view', 'guard_name' => 'web', 'group_name' => 'Flight'],
            ['name' => 'flight_restore', 'guard_name' => 'web', 'group_name' => 'Flight'],

            ['name' => 'route_view', 'guard_name' => 'web', 'group_name' => 'Route'],
            ['name' => 'route_create', 'guard_name' => 'web', 'group_name' => 'Route'],
            ['name' => 'route_edit', 'guard_name' => 'web', 'group_name' => 'Route'],
            ['name' => 'route_trash', 'guard_name' => 'web', 'group_name' => 'Route'],
            ['name' => 'route_trash_view', 'guard_name' => 'web', 'group_name' => 'Route'],
            ['name' => 'route_restore', 'guard_name' => 'web', 'group_name' => 'Route'],

            ['name' => 'travel_route_view', 'guard_name' => 'web', 'group_name' => 'Travel Route'],
            ['name' => 'travel_route_create', 'guard_name' => 'web', 'group_name' => 'Travel Route'],
            ['name' => 'travel_route_edit', 'guard_name' => 'web', 'group_name' => 'Travel Route'],
            ['name' => 'travel_route_trash', 'guard_name' => 'web', 'group_name' => 'Travel Route'],
            ['name' => 'travel_route_trash_view', 'guard_name' => 'web', 'group_name' => 'Travel Route'],
            ['name' => 'travel_route_restore', 'guard_name' => 'web', 'group_name' => 'Travel Route'],

            ['name' => 'airline_view', 'guard_name' => 'web', 'group_name' => 'Airline'],
            ['name' => 'airline_create', 'guard_name' => 'web', 'group_name' => 'Airline'],
            ['name' => 'airline_edit', 'guard_name' => 'web', 'group_name' => 'Airline'],
            ['name' => 'airline_trash', 'guard_name' => 'web', 'group_name' => 'Airline'],
            ['name' => 'airline_trash_view', 'guard_name' => 'web', 'group_name' => 'Airline'],
            ['name' => 'airline_restore', 'guard_name' => 'web', 'group_name' => 'Airline'],

            ['name' => 'train_view', 'guard_name' => 'web', 'group_name' => 'Train'],
            ['name' => 'train_create', 'guard_name' => 'web', 'group_name' => 'Train'],
            ['name' => 'train_edit', 'guard_name' => 'web', 'group_name' => 'Train'],
            ['name' => 'train_trash', 'guard_name' => 'web', 'group_name' => 'Train'],
            ['name' => 'train_trash_view', 'guard_name' => 'web', 'group_name' => 'Train'],
            ['name' => 'train_restore', 'guard_name' => 'web', 'group_name' => 'Train'],

            ['name' => 'vehicle_view', 'guard_name' => 'web', 'group_name' => 'Vehicle'],
            ['name' => 'vehicle_create', 'guard_name' => 'web', 'group_name' => 'Vehicle'],
            ['name' => 'vehicle_edit', 'guard_name' => 'web', 'group_name' => 'Vehicle'],
            ['name' => 'vehicle_trash', 'guard_name' => 'web', 'group_name' => 'Vehicle'],
            ['name' => 'vehicle_trash_view', 'guard_name' => 'web', 'group_name' => 'Vehicle'],
            ['name' => 'vehicle_restore', 'guard_name' => 'web', 'group_name' => 'Vehicle'],

            ['name' => 'training_session_view', 'guard_name' => 'web', 'group_name' => 'Training Session'],
            ['name' => 'training_session_create', 'guard_name' => 'web', 'group_name' => 'Training Session'],
            ['name' => 'training_session_edit', 'guard_name' => 'web', 'group_name' => 'Training Session'],
            ['name' => 'training_session_trash', 'guard_name' => 'web', 'group_name' => 'Training Session'],

            // Bookings & Pilgrims
            ['name' => 'booking_view', 'guard_name' => 'web', 'group_name' => 'Booking'],
            ['name' => 'booking_create', 'guard_name' => 'web', 'group_name' => 'Booking'],
            ['name' => 'booking_show', 'guard_name' => 'web', 'group_name' => 'Booking'],
            ['name' => 'booking_edit', 'guard_name' => 'web', 'group_name' => 'Booking'],
            ['name' => 'booking_trash', 'guard_name' => 'web', 'group_name' => 'Booking'],
            ['name' => 'booking_trash_view', 'guard_name' => 'web', 'group_name' => 'Booking'],
            ['name' => 'booking_restore', 'guard_name' => 'web', 'group_name' => 'Booking'],

            ['name' => 'pilgrim_badge_view', 'guard_name' => 'web', 'group_name' => 'Pilgrim Badge'],

            // Groups & Hajj Applications
            ['name' => 'haji_group_view', 'guard_name' => 'web', 'group_name' => 'Haji Group'],
            ['name' => 'haji_group_create', 'guard_name' => 'web', 'group_name' => 'Haji Group'],
            ['name' => 'haji_group_show', 'guard_name' => 'web', 'group_name' => 'Haji Group'],
            ['name' => 'haji_group_edit', 'guard_name' => 'web', 'group_name' => 'Haji Group'],
            ['name' => 'haji_group_trash', 'guard_name' => 'web', 'group_name' => 'Haji Group'],
            ['name' => 'haji_group_split', 'guard_name' => 'web', 'group_name' => 'Haji Group'],

            ['name' => 'arrival_group_view', 'guard_name' => 'web', 'group_name' => 'Arrival Group'],
            ['name' => 'arrival_group_create', 'guard_name' => 'web', 'group_name' => 'Arrival Group'],
            ['name' => 'arrival_group_show', 'guard_name' => 'web', 'group_name' => 'Arrival Group'],
            ['name' => 'arrival_group_edit', 'guard_name' => 'web', 'group_name' => 'Arrival Group'],
            ['name' => 'arrival_group_trash', 'guard_name' => 'web', 'group_name' => 'Arrival Group'],

            ['name' => 'departure_group_view', 'guard_name' => 'web', 'group_name' => 'Departure Group'],
            ['name' => 'departure_group_create', 'guard_name' => 'web', 'group_name' => 'Departure Group'],
            ['name' => 'departure_group_show', 'guard_name' => 'web', 'group_name' => 'Departure Group'],
            ['name' => 'departure_group_edit', 'guard_name' => 'web', 'group_name' => 'Departure Group'],
            ['name' => 'departure_group_trash', 'guard_name' => 'web', 'group_name' => 'Departure Group'],

            ['name' => 'hajj_application_view', 'guard_name' => 'web', 'group_name' => 'Hajj Application'],
            ['name' => 'hajj_application_show', 'guard_name' => 'web', 'group_name' => 'Hajj Application'],
            ['name' => 'hajj_application_edit', 'guard_name' => 'web', 'group_name' => 'Hajj Application'],
            ['name' => 'hajj_application_trash', 'guard_name' => 'web', 'group_name' => 'Hajj Application'],

            // Transport / Bus Assignment
            ['name' => 'bus_assignment_view', 'guard_name' => 'web', 'group_name' => 'Bus Assignment'],
            ['name' => 'bus_assignment_create', 'guard_name' => 'web', 'group_name' => 'Bus Assignment'],
            ['name' => 'bus_assignment_assign', 'guard_name' => 'web', 'group_name' => 'Bus Assignment'],
            ['name' => 'bus_assignment_export', 'guard_name' => 'web', 'group_name' => 'Bus Assignment'],

            // Reports & Filters
            ['name' => 'care_of_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'person_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'person_report_export', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'flight_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'flight_report_export', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'rooming_list_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'rooming_list_report_export', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'rooming_list_assign', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'check_in_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'check_in_report_export', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'hotel_person_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'hotel_person_report_export', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'maktab_report_view', 'guard_name' => 'web', 'group_name' => 'Reports'],
            ['name' => 'maktab_report_export', 'guard_name' => 'web', 'group_name' => 'Reports'],

            // Expenses & Transactions
            ['name' => 'expense_view', 'guard_name' => 'web', 'group_name' => 'Expense'],
            ['name' => 'expense_create', 'guard_name' => 'web', 'group_name' => 'Expense'],
            ['name' => 'expense_edit', 'guard_name' => 'web', 'group_name' => 'Expense'],
            ['name' => 'expense_trash', 'guard_name' => 'web', 'group_name' => 'Expense'],
            ['name' => 'expense_trash_view', 'guard_name' => 'web', 'group_name' => 'Expense'],
            ['name' => 'expense_restore', 'guard_name' => 'web', 'group_name' => 'Expense'],

            ['name' => 'expense_transaction_view', 'guard_name' => 'web', 'group_name' => 'Expense Transaction'],
            ['name' => 'expense_transaction_create', 'guard_name' => 'web', 'group_name' => 'Expense Transaction'],
            ['name' => 'expense_transaction_edit', 'guard_name' => 'web', 'group_name' => 'Expense Transaction'],
            ['name' => 'expense_transaction_trash', 'guard_name' => 'web', 'group_name' => 'Expense Transaction'],
            ['name' => 'expense_transaction_trash_view', 'guard_name' => 'web', 'group_name' => 'Expense Transaction'],
            ['name' => 'expense_transaction_restore', 'guard_name' => 'web', 'group_name' => 'Expense Transaction'],

            ['name' => 'client_Transactions_view', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],
            ['name' => 'client_Transactions_create', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],
            ['name' => 'client_Transactions_show', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],
            ['name' => 'client_Transactions_edit', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],
            ['name' => 'client_Transactions_trash', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],
            ['name' => 'client_Transactions_trash_view', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],
            ['name' => 'client_Transactions_restore', 'guard_name' => 'web', 'group_name' => 'Client Transactions'],

            ['name' => 'Ledger_Filter_view', 'guard_name' => 'web', 'group_name' => 'Ledger Filter'],
            ['name' => 'expense_filter_view', 'guard_name' => 'web', 'group_name' => 'Expense Filter'],
            ['name' => 'company_ledger_filter_view', 'guard_name' => 'web', 'group_name' => 'Company Filter'],

            // Mobile Operations Portal
            ['name' => 'mobile_ops_dashboard_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'mobile_ops_inquiry_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'umrah_package_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'domestic_package_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'international_package_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'gallery_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'book_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'guideline_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'video_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_country_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_country_create', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_country_edit', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_country_trash', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_country_trash_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_country_restore', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
            ['name' => 'visa_inquiry_view', 'guard_name' => 'web', 'group_name' => 'Mobile Ops'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name'], 'guard_name' => $permission['guard_name']],
                ['group_name' => $permission['group_name']]
            );
        }

        // Sync all permissions to Admin role
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::where('guard_name', 'web')->get());

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
