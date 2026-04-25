<?php

namespace Database\Seeders;

use App\Models\PricingRuleTemplate;
use Illuminate\Database\Seeder;

class PricingRuleTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'label' => 'Prix par kilomètre',
                'condition' => 'distance',
                'description' => 'Tarif fixe appliqué pour chaque kilomètre parcouru.',
            ],
            [
                'label' => 'Tarif de nuit',
                'condition' => 'night',
                'description' => 'Majoration appliquée pour les courses entre 21h et 6h.',
            ],
            [
                'label' => 'Assistance chargement',
                'condition' => 'assistance_people',
                'description' => 'Frais additionnels selon le nombre de personnes pour assister le chargement/déchargement.',
            ],
            // [
            //     'label' => 'Supplément poids > 50kg',
            //     'condition' => 'weight',
            //     'description' => 'Majoration si le poids dépasse 50 kg.',
            // ],
            [
                'label' => 'Fragilité',
                'condition' => 'fragile',
                'description' => 'Majoration appliquée si l’objet est fragile.',
            ],
            [
                'label' => 'Étages sans ascenseur',
                'condition' => 'floor',
                'description' => 'Majoration pour chaque étage à monter sans ascenseur.',
            ],
        ];

        foreach ($templates as $template) {
            PricingRuleTemplate::updateOrCreate(
                ['condition' => $template['condition']],
                [
                    'label' => $template['label'],
                    'description' => $template['description'],
                ]
            );
        }
    }
}
