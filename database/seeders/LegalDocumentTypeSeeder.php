<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LegalDocumentType;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LegalDocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $legalDocumentTypes = [
            [
                'code' => 'privacy_policy',
                'name' => 'Politique de confidentialité',
            ],
            [
                'code' => 'terms_of_service',
                'name' => 'Conditions d\'utilisation',
            ],
            [
                'code' => 'terms_of_transport',
                'name' => 'Conditions de transport',
            ],
        ];

        foreach ($legalDocumentTypes as $type) {
            LegalDocumentType::create($type);
        }
    }
}
