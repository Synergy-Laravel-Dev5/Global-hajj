<?php

namespace Database\Seeders;

use App\Models\Route as RouteModel;
use App\Models\Season;
use App\Models\TravelRoute;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class TransportMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Routes (Route CRUD)
        $routePairs = [
            ['start_place' => 'Jeddah Airport', 'end_place' => 'Makkah Hotel'],
            ['start_place' => 'Makkah Hotel', 'end_place' => 'Azizia Building'],
            ['start_place' => 'Azizia Building', 'end_place' => 'Mina'],
            ['start_place' => 'Mina', 'end_place' => 'Arafat'],
            ['start_place' => 'Arafat', 'end_place' => 'Muzdalifah'],
            ['start_place' => 'Muzdalifah', 'end_place' => 'Mina'],
            ['start_place' => 'Mina', 'end_place' => 'Azizia Building'],
            ['start_place' => 'Makkah Hotel', 'end_place' => 'Madinah Hotel'],
            ['start_place' => 'Azizia Building', 'end_place' => 'Madinah Hotel'],
            ['start_place' => 'Madinah Hotel', 'end_place' => 'Makkah Hotel'],
            ['start_place' => 'Makkah Hotel', 'end_place' => 'Jeddah Airport'],
            ['start_place' => 'Madinah Hotel', 'end_place' => 'Jeddah Airport'],
            ['start_place' => 'Madinah Airport', 'end_place' => 'Madinah Hotel'],
            ['start_place' => 'Madinah Hotel', 'end_place' => 'Madinah Airport'],
            ['start_place' => 'Makkah Ziyarat', 'end_place' => 'Makkah Ziyarat'],
            ['start_place' => 'Madinah Ziyarat', 'end_place' => 'Madinah Ziyarat'],
        ];

        $routeIds = [];
        foreach ($routePairs as $pair) {
            $r = RouteModel::firstOrCreate(
                ['start_place' => $pair['start_place'], 'end_place' => $pair['end_place']],
                ['status' => 'active']
            );
            $routeIds[$pair['start_place'] . '->' . $pair['end_place']] = $r->id;
        }

        // 2. Vehicles (Vehicle CRUD)
        $vehiclesData = [
            ['vehicle_type' => 'Air Conditioned Private Bus', 'brand_name' => 'Mercedes / Yutong', 'status' => 'active'],
            ['vehicle_type' => 'Bus / Coach', 'brand_name' => 'Higer / King Long', 'status' => 'active'],
            ['vehicle_type' => 'Coaster', 'brand_name' => 'Toyota', 'status' => 'active'],
            ['vehicle_type' => 'Hiace / Van', 'brand_name' => 'Toyota', 'status' => 'active'],
            ['vehicle_type' => 'GMC / SUV', 'brand_name' => 'GMC Yukon', 'status' => 'active'],
            ['vehicle_type' => 'Private Car', 'brand_name' => 'Toyota Camry', 'status' => 'active'],
            ['vehicle_type' => 'Haramain Train', 'brand_name' => 'Haramain High Speed Rail', 'status' => 'active'],
        ];

        $vehicleMap = [];
        foreach ($vehiclesData as $vData) {
            $v = Vehicle::firstOrCreate(
                ['vehicle_type' => $vData['vehicle_type']],
                $vData
            );
            $vehicleMap[$vData['vehicle_type']] = $v->id;
        }

        // 3. Travel Routes (Travel Route CRUD / Transport Sectors)
        $activeSeason = Season::where('is_active', true)->first();
        $seasonId = $activeSeason?->id;

        $travelRoutesData = [
            [
                'name' => 'Karachi -> Jeddah -> Makkah -> Madinah -> Karachi',
                'vehicle_type' => 'Air Conditioned Private Bus',
                'sharing_type' => 'Group',
                'routes' => [
                    'Jeddah Airport->Makkah Hotel',
                    'Makkah Hotel->Azizia Building',
                    'Azizia Building->Mina',
                    'Mina->Arafat',
                    'Arafat->Muzdalifah',
                    'Muzdalifah->Mina',
                    'Mina->Azizia Building',
                    'Azizia Building->Madinah Hotel',
                    'Madinah Hotel->Jeddah Airport',
                ],
            ],
            [
                'name' => 'Jeddah -> Makkah -> Azizia -> Mina -> Arafat -> Muzdalifah -> Madinah -> Jeddah',
                'vehicle_type' => 'Air Conditioned Private Bus',
                'sharing_type' => 'Group',
                'routes' => [
                    'Jeddah Airport->Makkah Hotel',
                    'Makkah Hotel->Azizia Building',
                    'Azizia Building->Mina',
                    'Mina->Arafat',
                    'Arafat->Muzdalifah',
                    'Muzdalifah->Mina',
                    'Mina->Azizia Building',
                    'Azizia Building->Madinah Hotel',
                    'Madinah Hotel->Jeddah Airport',
                ],
            ],
            [
                'name' => 'Jeddah Airport -> Makkah -> Madinah -> Madinah Airport',
                'vehicle_type' => 'GMC / SUV',
                'sharing_type' => 'Private',
                'routes' => [
                    'Jeddah Airport->Makkah Hotel',
                    'Makkah Hotel->Madinah Hotel',
                    'Madinah Hotel->Madinah Airport',
                ],
            ],
            [
                'name' => 'Makkah & Madinah Ziyarat Package',
                'vehicle_type' => 'Bus / Coach',
                'sharing_type' => 'Group',
                'routes' => [
                    'Makkah Ziyarat->Makkah Ziyarat',
                    'Madinah Ziyarat->Madinah Ziyarat',
                ],
            ],
            [
                'name' => 'Makkah to Madinah (Haramain Train)',
                'vehicle_type' => 'Haramain Train',
                'sharing_type' => 'Economy',
                'routes' => [
                    'Makkah Hotel->Madinah Hotel',
                ],
            ],
        ];

        foreach ($travelRoutesData as $trData) {
            $tr = TravelRoute::withoutSeasonScope()->firstOrCreate(
                ['name' => $trData['name']],
                [
                    'season_id' => $seasonId,
                    'vehicle_id' => $vehicleMap[$trData['vehicle_type']] ?? null,
                    'sharing_type' => $trData['sharing_type'],
                    'status' => 'active',
                ]
            );

            $syncIds = [];
            foreach ($trData['routes'] as $key) {
                if (isset($routeIds[$key])) {
                    $syncIds[] = $routeIds[$key];
                }
            }
            if (!empty($syncIds)) {
                $tr->routes()->syncWithoutDetaching($syncIds);
            }
        }
    }
}
