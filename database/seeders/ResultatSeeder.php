<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Epreuve;
use App\Models\Resultat;
use Illuminate\Database\Seeder;

class ResultatSeeder extends Seeder
{
    public function run(): void
    {
        $e1 = Epreuve::where('code', 'EPR-001')->first()->id ?? 1;
        $e2 = Epreuve::where('code', 'EPR-002')->first()->id ?? 2;

        $aJacobs = Athlete::where('code', 'ATH-005')->first()->id ?? 5;
        $aKerley = Athlete::where('code', 'ATH-006')->first()->id ?? 6;
        $aSeville = Athlete::where('code', 'ATH-007')->first()->id ?? 7;

        $aRichardson = Athlete::where('code', 'ATH-008')->first()->id ?? 8;
        $aThompson = Athlete::where('code', 'ATH-002')->first()->id ?? 2;
        $aAsher = Athlete::where('code', 'ATH-009')->first()->id ?? 9;

        // Podium 100m Hommes
        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $e1,
            'athlete_id' => $aJacobs,
            'rang' => 1,
            'performance' => '9.72s',
            'medaille' => 'OR',
            'est_record_olympique' => true
        ]);
        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $e1,
            'athlete_id' => $aKerley,
            'rang' => 2,
            'performance' => '9.75s',
            'medaille' => 'ARGENT'
        ]);
        Resultat::create([
            'code' => 'RES-001',
            'epreuve_id' => $e1,
            'athlete_id' => $aSeville,
            'rang' => 3,
            'performance' => '9.78s',
            'medaille' => 'BRONZE'
        ]);

        // Podium 100m Femmes
        Resultat::create([
            'code' => 'RES-002',
            'epreuve_id' => $e2,
            'athlete_id' => $aRichardson,
            'rang' => 1,
            'performance' => '10.61s',
            'medaille' => 'OR'
        ]);
        Resultat::create([
            'code' => 'RES-002',
            'epreuve_id' => $e2,
            'athlete_id' => $aThompson,
            'rang' => 2,
            'performance' => '10.64s',
            'medaille' => 'ARGENT'
        ]);
        Resultat::create([
            'code' => 'RES-002',
            'epreuve_id' => $e2,
            'athlete_id' => $aAsher,
            'rang' => 3,
            'performance' => '10.69s',
            'medaille' => 'BRONZE'
        ]);
    }
}
