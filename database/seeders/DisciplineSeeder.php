<?php

namespace Database\Seeders;

use App\Models\Discipline;
use Illuminate\Database\Seeder;

class DisciplineSeeder extends Seeder
{
    public function run(): void
    {
        $disciplines = [
            [
                'code' => 'DIS-001',
                'nom' => 'Athlétisme',
                'description' => 'Course, sauts, lancers et épreuves combinées.',
                'categorie' => 'Endurance / Vitesse',
                'lieu' => 'Stade Léopold Sédar Senghor',
                'statut' => 'Actif',
            ],
            [
                'code' => 'DIS-002',
                'nom' => 'Natation',
                'description' => 'Nage libre, dos, brasse, papillon et relais.',
                'categorie' => 'Sports aquatiques',
                'lieu' => 'Centre Aquatique de Diamniadio',
                'statut' => 'Actif',
            ],
            [
                'code' => 'DIS-003',
                'nom' => 'Judo',
                'description' => 'Épreuves par catégories de poids, H & F.',
                'categorie' => 'Arts martiaux',
                'lieu' => 'Palais des Sports de Dakar',
                'statut' => 'Actif',
            ],
            [
                'code' => 'DIS-004',
                'nom' => 'Lutte',
                'description' => 'Lutte libre et lutte gréco-romaine.',
                'categorie' => 'Sports de combat',
                'lieu' => 'Arène Nationale',
                'statut' => 'Actif',
            ],
            [
                'code' => 'DIS-005',
                'nom' => 'Boxe',
                'description' => 'Épreuves masculines et féminines par poids.',
                'categorie' => 'Sports de combat',
                'lieu' => 'Palais des Sports de Dakar',
                'statut' => 'Actif',
            ],
            [
                'code' => 'DIS-006',
                'nom' => 'Cyclisme',
                'description' => 'Route, piste, VTT et BMX.',
                'categorie' => 'Sports mécaniques',
                'lieu' => 'Vélodrome de Dakar',
                'statut' => 'Actif',
            ],
        ];

        foreach ($disciplines as $data) {
            Discipline::updateOrCreate(['code' => $data['code']], $data);
        }
    }
}
