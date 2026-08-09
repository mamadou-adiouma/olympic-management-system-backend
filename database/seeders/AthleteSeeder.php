<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Discipline;
use Illuminate\Database\Seeder;

class AthleteSeeder extends Seeder
{
    public function run(): void
    {
        $ath = Discipline::where('code', 'DIS-001')->first()->id ?? 1;
        $nat = Discipline::where('code', 'DIS-002')->first()->id ?? 2;

        $athletes = [
            [
                'code' => 'ATH-001',
                'nom' => 'Kipchoge',
                'prenom' => 'Eliud',
                'sexe' => 'H',
                'date_naissance' => '1984-11-05',
                'iso_pays' => 'KE',
                'nationalite' => 'Kenya',
                'continent' => 'Afrique',
                'discipline_id' => $ath,
                'taille' => 167,
                'poids' => 52.00
            ],
            [
                'code' => 'ATH-002',
                'nom' => 'Thompson-Herah',
                'prenom' => 'Elaine',
                'sexe' => 'F',
                'date_naissance' => '1992-06-28',
                'iso_pays' => 'JM',
                'nationalite' => 'Jamaïque',
                'continent' => 'Amériques',
                'discipline_id' => $ath,
                'taille' => 167,
                'poids' => 57.00
            ],
            [
                'code' => 'ATH-003',
                'nom' => 'Dressel',
                'prenom' => 'Caeleb',
                'sexe' => 'H',
                'date_naissance' => '1996-08-16',
                'iso_pays' => 'US',
                'nationalite' => 'États-Unis',
                'continent' => 'Amériques',
                'discipline_id' => $nat,
                'taille' => 191,
                'poids' => 88.00
            ],
            [
                'code' => 'ATH-004',
                'nom' => 'Ledecky',
                'prenom' => 'Katie',
                'sexe' => 'F',
                'date_naissance' => '1997-03-17',
                'iso_pays' => 'US',
                'nationalite' => 'États-Unis',
                'continent' => 'Amériques',
                'discipline_id' => $nat,
                'taille' => 183,
                'poids' => 73.00
            ],
            [
                'code' => 'ATH-005',
                'nom' => 'Jacobs',
                'prenom' => 'Marcell',
                'sexe' => 'H',
                'date_naissance' => '1994-09-26',
                'iso_pays' => 'IT',
                'nationalite' => 'Italie',
                'continent' => 'Europe',
                'discipline_id' => $ath,
                'taille' => 188,
                'poids' => 84.00
            ],
            [
                'code' => 'ATH-006',
                'nom' => 'Kerley',
                'prenom' => 'Fred',
                'sexe' => 'H',
                'date_naissance' => '1995-05-07',
                'iso_pays' => 'US',
                'nationalite' => 'États-Unis',
                'continent' => 'Amériques',
                'discipline_id' => $ath,
                'taille' => 191,
                'poids' => 93.00
            ],
            [
                'code' => 'ATH-007',
                'nom' => 'Seville',
                'prenom' => 'Oblique',
                'sexe' => 'H',
                'date_naissance' => '2001-03-16',
                'iso_pays' => 'JM',
                'nationalite' => 'Jamaïque',
                'continent' => 'Amériques',
                'discipline_id' => $ath,
                'taille' => 178,
                'poids' => 71.00
            ],
            [
                'code' => 'ATH-008',
                'nom' => 'Richardson',
                'prenom' => 'Sha\'Carri',
                'sexe' => 'F',
                'date_naissance' => '2000-03-25',
                'iso_pays' => 'US',
                'nationalite' => 'États-Unis',
                'continent' => 'Amériques',
                'discipline_id' => $ath,
                'taille' => 155,
                'poids' => 48.00
            ],
            [
                'code' => 'ATH-009',
                'nom' => 'Asher-Smith',
                'prenom' => 'Dina',
                'sexe' => 'F',
                'date_naissance' => '1995-12-04',
                'iso_pays' => 'GB',
                'nationalite' => 'Grande-Bretagne',
                'continent' => 'Europe',
                'discipline_id' => $ath,
                'taille' => 164,
                'poids' => 58.00
            ],
        ];

        foreach ($athletes as $data) {
            Athlete::updateOrCreate(['code' => $data['code']], $data);
        }
    }
}
