<?php

namespace Database\Seeders;

use App\Models\Discipline;
use App\Models\Epreuve;
use Illuminate\Database\Seeder;

class EpreuveSeeder extends Seeder
{
    public function run(): void
    {
        $ath = Discipline::where('code', 'DIS-001')->first()->id ?? 1;
        $nat = Discipline::where('code', 'DIS-002')->first()->id ?? 2;

        $epreuves = [
            [
                'code' => 'EPR-001',
                'nom' => '100m Hommes — Finale',
                'discipline_id' => $ath,
                'sexe' => 'H',
                'date_epreuve' => '2026-08-02',
                'heure_epreuve' => '21:00:00',
                'lieu' => 'Stade Léopold Sédar Senghor',
                'nb_inscrits' => 8,
                'statut' => 'Terminé'
            ],
            [
                'code' => 'EPR-002',
                'nom' => '100m Femmes — Finale',
                'discipline_id' => $ath,
                'sexe' => 'F',
                'date_epreuve' => '2026-08-02',
                'heure_epreuve' => '21:20:00',
                'lieu' => 'Stade Léopold Sédar Senghor',
                'nb_inscrits' => 8,
                'statut' => 'Terminé'
            ],
            [
                'code' => 'EPR-003',
                'nom' => '200m Nage libre Femmes',
                'discipline_id' => $nat,
                'sexe' => 'F',
                'date_epreuve' => '2026-08-03',
                'heure_epreuve' => '10:00:00',
                'lieu' => 'Centre Aquatique',
                'nb_inscrits' => 16,
                'statut' => 'Terminé'
            ],
            [
                'code' => 'EPR-004',
                'nom' => '100m Haies Femmes',
                'discipline_id' => $ath,
                'sexe' => 'F',
                'date_epreuve' => '2026-08-03',
                'heure_epreuve' => '19:45:00',
                'lieu' => 'Stade Léopold Sédar Senghor',
                'nb_inscrits' => 8,
                'statut' => 'Terminé'
            ],
            [
                'code' => 'EPR-005',
                'nom' => 'Saut en hauteur Hommes',
                'discipline_id' => $ath,
                'sexe' => 'H',
                'date_epreuve' => '2026-08-03',
                'heure_epreuve' => '20:30:00',
                'lieu' => 'Stade Léopold Sédar Senghor',
                'nb_inscrits' => 12,
                'statut' => 'Terminé'
            ],
            [
                'code' => 'EPR-006',
                'nom' => '400m Nage libre Hommes',
                'discipline_id' => $nat,
                'sexe' => 'H',
                'date_epreuve' => '2026-08-04',
                'heure_epreuve' => '09:30:00',
                'lieu' => 'Centre Aquatique',
                'nb_inscrits' => 16,
                'statut' => 'En cours'
            ],
        ];

        foreach ($epreuves as $data) {
            Epreuve::updateOrCreate(['code' => $data['code']], $data);
        }
    }
}
