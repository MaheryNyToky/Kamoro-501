<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KamoroHotelSeeder extends Seeder
{
    public function run(): void
    {
        // Le conteneur lance le seeder à chaque démarrage : ne jamais
        // réinitialiser le mot de passe d'un compte déjà existant.
        User::firstOrCreate(
            ['email' => 'superadmin@kamorohotel.com'],
            ['name' => 'Super Admin Kamoro', 'password' => Hash::make('super181802'), 'role' => 'superadmin']
        );

        $roomsData = [
            ['room_number' => '01A', 'type' => 'Chambre double', 'model' => 'Double', 'price' => 85000],
            ['room_number' => '01B', 'type' => 'Chambre double', 'model' => 'Double', 'price' => 80000],
            ['room_number' => '02A', 'type' => 'Chambre double', 'model' => 'Double', 'price' => 85000],
            ['room_number' => '02B', 'type' => 'Chambre double', 'model' => 'Twin', 'price' => 80000],
            ['room_number' => '11A', 'type' => 'Chambre double', 'model' => 'Double', 'price' => 90000],
            ['room_number' => '11B', 'type' => 'Chambre double', 'model' => 'Twin', 'price' => 85000],
            ['room_number' => '12A', 'type' => 'Chambre double', 'model' => 'Double', 'price' => 90000],
            ['room_number' => '12B', 'type' => 'Chambre double', 'model' => 'Double', 'price' => 85000],
            ['room_number' => '21', 'type' => 'Chambre double standard', 'model' => 'Double', 'price' => 115000],
            ['room_number' => '22', 'type' => 'Chambre double standard', 'model' => 'Double', 'price' => 115000],
            ['room_number' => '23', 'type' => 'Chambre double standard', 'model' => 'Double', 'price' => 115000],
            ['room_number' => '24', 'type' => 'Chambre double standard', 'model' => 'Double', 'price' => 115000],
            ['room_number' => '31', 'type' => 'Chambre double supérieure', 'model' => 'Double', 'price' => 140000],
        ];

        foreach ($roomsData as $roomData) {
            // Le seeder est lance a chaque demarrage Docker : ne jamais
            // synchroniser les chambres et leurs tarifs avec la grille officielle.
            Room::updateOrCreate(
                ['room_number' => $roomData['room_number']],
                [
                    'type' => $roomData['type'],
                    'model' => $roomData['model'],
                    'base_price_ariary' => $roomData['price'],
                    'is_fixed_price' => false,
                ]
            );
        }

        Room::query()->whereNotIn('room_number', array_column($roomsData, 'room_number'))->delete();
    }
}
