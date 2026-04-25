<?php

namespace Database\Seeders;

use App\Models\VehicleType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $templates = [
            [
                'name' => 'Moto',
                'description' => 'Engin à 2 roues.',
            ],
            [
                'name' => 'Tricycle',
                'description' => 'Engin à 3 roues.',
            ],
            [
                'name' => 'Voiture',
                'description' => 'Engin à 4 roues.',
            ],
            [
                'name' => 'Van',
                'description' => 'Engin à 4 roues poids moyen.',
            ]
        ];

        foreach ($templates as $template) {
            VehicleType::updateOrCreate(
                ['name' => $template['name']],
                [
                    'description' => $template['description'],
                ]
            );
        }
    }
}
