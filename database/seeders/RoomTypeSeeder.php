<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $roomTypes = [
            ['name' => 'Single', 'code' => 'single', 'capacity' => 1, 'description' => 'Single room (1 bed / 1 person)', 'status' => 'active'],
            ['name' => 'Double', 'code' => 'double', 'capacity' => 2, 'description' => 'Double room (2 beds / 2 persons)', 'status' => 'active'],
            ['name' => 'Triple', 'code' => 'triple', 'capacity' => 3, 'description' => 'Triple room (3 beds / 3 persons)', 'status' => 'active'],
            ['name' => 'Quad', 'code' => 'quad', 'capacity' => 4, 'description' => 'Quad room (4 beds / 4 persons)', 'status' => 'active'],
            ['name' => 'Quint', 'code' => 'quint', 'capacity' => 5, 'description' => 'Quint room (5 beds / 5 persons)', 'status' => 'active'],
            ['name' => 'Sharing', 'code' => 'sharing', 'capacity' => 4, 'description' => 'Standard sharing room / bed basis', 'status' => 'active'],
            ['name' => 'Suite', 'code' => 'suite', 'capacity' => 2, 'description' => 'Executive / Suite room', 'status' => 'active'],
            ['name' => 'Bed', 'code' => 'bed', 'capacity' => 1, 'description' => 'Single bed basis', 'status' => 'active'],
            // Azizia room types
            ['name' => 'Azizia Double', 'code' => 'azizia_double', 'capacity' => 2, 'description' => 'Azizia separate double room (2 persons)', 'status' => 'active'],
            ['name' => 'Azizia Triple', 'code' => 'azizia_triple', 'capacity' => 3, 'description' => 'Azizia separate triple room (3 persons)', 'status' => 'active'],
            ['name' => 'Azizia Quad', 'code' => 'azizia_quad', 'capacity' => 4, 'description' => 'Azizia separate quad room (4 persons)', 'status' => 'active'],
            ['name' => 'Azizia Sharing (5/6 Persons)', 'code' => 'azizia_sharing', 'capacity' => 6, 'description' => 'Azizia building sharing room (5-6 persons)', 'status' => 'active'],
        ];

        foreach ($roomTypes as $data) {
            RoomType::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
