<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $hotels = [
            ['name' => 'Fairmont Makkah', 'hotel_number' => 'HTL-001', 'code' => 'FRM-MAK', 'place' => 'Makkah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Dar Al Tawhid Makkah', 'hotel_number' => 'HTL-002', 'code' => 'DAT-MAK', 'place' => 'Makkah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Anjum Makkah', 'hotel_number' => 'HTL-003', 'code' => 'ANJ-MAK', 'place' => 'Makkah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Pullman ZamZam Makkah', 'hotel_number' => 'HTL-004', 'code' => 'PUL-MAK', 'place' => 'Makkah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Swissôtel Makkah', 'hotel_number' => 'HTL-005', 'code' => 'SWS-MAK', 'place' => 'Makkah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Shaza Madinah', 'hotel_number' => 'HTL-006', 'code' => 'SHZ-MED', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Dar Al Taqwa Madinah', 'hotel_number' => 'HTL-007', 'code' => 'DAT-MED', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Pullman Zamzam Madinah', 'hotel_number' => 'HTL-008', 'code' => 'PUL-MED', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Hilton Madinah', 'hotel_number' => 'HTL-009', 'code' => 'HLT-MED', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            // Additional hotels & buildings referenced in Hajj packages
            ['name' => 'Fairmont Hotel Clock Royal Tower', 'hotel_number' => 'HTL-010', 'code' => 'FCT-MAK', 'place' => 'Makkah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Rowaa Al Makarem Hotel Azizia', 'hotel_number' => 'HTL-011', 'code' => 'RAM-AZ1', 'place' => 'Azizia', 'accommodation_type' => 'Building', 'accommodation_category' => 'Azizia Hotel/Building', 'status' => 'active'],
            ['name' => 'Rowaa Al Makarem Hotel', 'hotel_number' => 'HTL-012', 'code' => 'RAM-AZ2', 'place' => 'Azizia', 'accommodation_type' => 'Building', 'accommodation_category' => 'Azizia Hotel/Building', 'status' => 'active'],
            ['name' => 'Azizia Building', 'hotel_number' => 'HTL-013', 'code' => 'AZB-AZ1', 'place' => 'Azizia', 'accommodation_type' => 'Building', 'accommodation_category' => 'Azizia Building', 'status' => 'active'],
            ['name' => 'Dar Al Iman Intercontinental Hotel', 'hotel_number' => 'HTL-014', 'code' => 'DAI-MED1', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Dar Al Iman Intercontinental Hotel Madinah', 'hotel_number' => 'HTL-015', 'code' => 'DAI-MED2', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Nusk Al Hijra', 'hotel_number' => 'HTL-016', 'code' => 'NAH-MED', 'place' => 'Medinah', 'accommodation_type' => 'Hotel', 'accommodation_category' => '5 Star', 'status' => 'active'],
            ['name' => 'Category A Zone 1', 'hotel_number' => 'HTL-017', 'code' => 'CAZ1-MNA', 'place' => 'Mina / Arafat', 'accommodation_type' => 'Camp', 'accommodation_category' => 'Maktab Camp Zone 1', 'status' => 'active'],
            ['name' => 'Maktab Camp', 'hotel_number' => 'HTL-018', 'code' => 'MKT-MNA', 'place' => 'Mina / Arafat', 'accommodation_type' => 'Camp', 'accommodation_category' => 'Maktab Camp', 'status' => 'active'],
        ];

        foreach ($hotels as $data) {
            Hotel::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
