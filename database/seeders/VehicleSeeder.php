<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'brand' => 'Peugeot',
                'model' => '208',
                'category' => 'Citadine',
                'transmission' => 'Manuelle',
                'fuel_type' => 'Essence',
                'seats' => 5,
                'price_per_day' => 29.00,
                'image_url' => 'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800',
                'description' => 'Idéale pour la ville, économique et facile à conduire.',
                'available' => true,
            ],
            [
                'brand' => 'Renault',
                'model' => 'Clio',
                'category' => 'Citadine',
                'transmission' => 'Automatique',
                'fuel_type' => 'Diesel',
                'seats' => 5,
                'price_per_day' => 35.00,
                'image_url' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800',
                'description' => 'Confort et technologie pour vos déplacements urbains.',
                'available' => true,
            ],
            [
                'brand' => 'Dacia',
                'model' => 'Duster',
                'category' => 'SUV',
                'transmission' => 'Manuelle',
                'fuel_type' => 'Diesel',
                'seats' => 5,
                'price_per_day' => 45.00,
                'image_url' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800',
                'description' => 'Robuste et spacieux, parfait pour les escapades.',
                'available' => true,
            ],
            [
                'brand' => 'Volkswagen',
                'model' => 'Golf',
                'category' => 'Berline',
                'transmission' => 'Automatique',
                'fuel_type' => 'Essence',
                'seats' => 5,
                'price_per_day' => 40.00,
                'image_url' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800',
                'description' => 'Élégance et performance pour vos trajets quotidiens.',
                'available' => true,
            ],
            [
                'brand' => 'Renault',
                'model' => 'Trafic',
                'category' => 'Utilitaire',
                'transmission' => 'Manuelle',
                'fuel_type' => 'Diesel',
                'seats' => 3,
                'price_per_day' => 60.00,
                'image_url' => 'https://images.unsplash.com/photo-1562576853-00534024b9f2?w=800',
                'description' => 'Grand espace de chargement pour vos besoins professionnels.',
                'available' => true,
            ],
            [
                'brand' => 'BMW',
                'model' => 'X3',
                'category' => 'SUV Premium',
                'transmission' => 'Automatique',
                'fuel_type' => 'Diesel',
                'seats' => 5,
                'price_per_day' => 75.00,
                'image_url' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800',
                'description' => 'Luxe et confort pour une expérience de conduite exceptionnelle.',
                'available' => true,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
