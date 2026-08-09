<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Discipline;
use App\Models\Athlete;
use App\Models\Epreuve;
use App\Models\Resultat;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disciplines
        $ath = Discipline::create([
            'code' => 'DIS-001',
            'nom' => 'Athlétisme',
            'description' => 'Course, sauts, lancers et épreuves combinées.',
            'categorie' => 'Endurance / Vitesse',
            'lieu' => 'Stade Léopold Sédar Senghor',
            'statut' => 'Actif'
        ]);
        $nat = Discipline::create([
            'code' => 'DIS-002',
            'nom' => 'Natation',
            'description' => 'Nage libre, dos, brasse, papillon et relais.',
            'categorie' => 'Sports aquatiques',
            'lieu' => 'Centre Aquatique de Diamniadio',
            'statut' => 'Actif'
        ]);
        $jud = Discipline::create([
            'code' => 'DIS-003',
            'nom' => 'Judo',
            'description' => 'Épreuves par catégories de poids, H & F.',
            'categorie' => 'Arts martiaux',
            'lieu' => 'Palais des Sports de Dakar',
            'statut' => 'Actif'
        ]);

        // Athlètes
        $a1 = Athlete::create([
            'code' => 'ATH-001',
            'nom' => 'Kipchoge',
            'prenom' => 'Eliud',
            'sexe' => 'H',
            'date_naissance' => '1984-11-05',
            'iso_pays' => 'KE',
            'nationalite' => 'Kenya',
            'continent' => 'Afrique',
            'discipline_id' => $ath->id,
            'taille' => 167,
            'poids' => 52.00
        ]);

        $a2 = Athlete::create([
            'code' => 'ATH-002',
            'nom' => 'Thompson-Herah',
            'prenom' => 'Elaine',
            'sexe' => 'F',
            'date_naissance' => '1992-06-28',
            'iso_pays' => 'JM',
            'nationalite' => 'Jamaïque',
            'continent' => 'Amériques',
            'discipline_id' => $ath->id,
            'taille' => 167,
            'poids' => 57.00
        ]);

        $a3 = Athlete::create([
            'code' => 'ATH-003',
            'nom' => 'Dressel',
            'prenom' => 'Caeleb',
            'sexe' => 'H',
            'date_naissance' => '1996-08-16',
            'iso_pays' => 'US',
            'nationalite' => 'États-Unis',
            'continent' => 'Amériques',
            'discipline_id' => $nat->id,
            'taille' => 191,
            'poids' => 88.00
        ]);

        $a4 = Athlete::create([
            'code' => 'ATH-004',
            'nom' => 'Ledecky',
            'prenom' => 'Katie',
            'sexe' => 'F',
            'date_naissance' => '1997-03-17',
            'iso_pays' => 'US',
            'nationalite' => 'États-Unis',
            'continent' => 'Amériques',
            'discipline_id' => $nat->id,
            'taille' => 183,
            'poids' => 73.00
        ]);

        $a5 = Athlete::create([
            'code' => 'ATH-005',
            'nom' => 'Jacobs',
            'prenom' => 'Marcell',
            'sexe' => 'H',
            'date_naissance' => '1994-09-26',
            'iso_pays' => 'IT',
            'nationalite' => 'Italie',
            'continent' => 'Europe',
            'discipline_id' => $ath->id,
            'taille' => 188,
            'poids' => 84.00
        ]);

        $a6 = Athlete::create([
            'code' => 'ATH-006',
            'nom' => 'Kerley',
            'prenom' => 'Fred',
            'sexe' => 'H',
            'date_naissance' => '1995-05-07',
            'iso_pays' => 'US',
            'nationalite' => 'États-Unis',
            'continent' => 'Amériques',
            'discipline_id' => $ath->id,
            'taille' => 191,
            'poids' => 93.00
        ]);

        $a7 = Athlete::create([
            'code' => 'ATH-007',
            'nom' => 'Seville',
            'prenom' => 'Oblique',
            'sexe' => 'H',
            'date_naissance' => '2001-03-16',
            'iso_pays' => 'JM',
            'nationalite' => 'Jamaïque',
            'continent' => 'Amériques',
            'discipline_id' => $ath->id,
            'taille' => 178,
            'poids' => 71.00
        ]);

        $a8 = Athlete::create([
            'code' => 'ATH-008',
            'nom' => 'Richardson',
            'prenom' => 'Sha\'Carri',
            'sexe' => 'F',
            'date_naissance' => '2000-03-25',
            'iso_pays' => 'US',
            'nationalite' => 'États-Unis',
            'continent' => 'Amériques',
            'discipline_id' => $ath->id,
            'taille' => 155,
            'poids' => 48.00
        ]);

        $a9 = Athlete::create([
            'code' => 'ATH-009',
            'nom' => 'Asher-Smith',
            'prenom' => 'Dina',
            'sexe' => 'F',
            'date_naissance' => '1995-12-04',
            'iso_pays' => 'GB',
            'nationalite' => 'Grande-Bretagne',
            'continent' => 'Europe',
            'discipline_id' => $ath->id,
            'taille' => 164,
            'poids' => 58.00
        ]);

        // Épreuves
        $e1 = Epreuve::create([
            'code' => 'EPR-001',
            'nom' => '100m Hommes — Finale',
            'discipline_id' => $ath->id,
            'sexe' => 'H',
            'date_epreuve' => '2026-08-02',
            'heure_epreuve' => '21:00:00',
            'lieu' => 'Stade Léopold Sédar Senghor',
            'nb_inscrits' => 8,
            'statut' => 'Terminé'
        ]);

        $e2 = Epreuve::create([
            'code' => 'EPR-002',
            'nom' => '100m Femmes — Finale',
            'discipline_id' => $ath->id,
            'sexe' => 'F',
            'date_epreuve' => '2026-08-02',
            'heure_epreuve' => '21:20:00',
            'lieu' => 'Stade Léopold Sédar Senghor',
            'nb_inscrits' => 8,
            'statut' => 'Terminé'
        ]);

        // Résultats
        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $e1->id,
            'athlete_id' => $a5->id,
            'rang' => 1,
            'performance' => '9.72s',
            'medaille' => 'OR',
            'est_record_olympique' => true
        ]);

        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $e1->id,
            'athlete_id' => $a6->id,
            'rang' => 2,
            'performance' => '9.75s',
            'medaille' => 'ARGENT'
        ]);

        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $e1->id,
            'athlete_id' => $a7->id,
            'rang' => 3,
            'performance' => '9.78s',
            'medaille' => 'BRONZE'
        ]);

        Resultat::create([
            'code' => 'RES-002',
            'epreuve_id' => $e2->id,
            'athlete_id' => $a8->id,
            'rang' => 1,
            'performance' => '10.61s',
            'medaille' => 'OR'
        ]);

        Resultat::create([
            'code' => 'RES-002',
            'epreuve_id' => $e2->id,
            'athlete_id' => $a2->id,
            'rang' => 2,
            'performance' => '10.64s',
            'medaille' => 'ARGENT'
        ]);
        
        Resultat::create([
            'code' => 'RES-002',
            'epreuve_id' => $e2->id,
            'athlete_id' => $a9->id,
            'rang' => 3,
            'performance' => '10.69s',
            'medaille' => 'BRONZE'
        ]);
    }
}
