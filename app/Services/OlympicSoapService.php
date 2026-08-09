<?php

namespace App\Services;

use App\Models\Athlete;
use App\Models\Resultat;

class OlympicSoapService
{
    public function getAthleteHistory($codeAthlete)
    {
        $athlete = Athlete::where('code', $codeAthlete)->first();
        if (!$athlete) {
            return ['error' => 'Athlète non trouvé'];
        }

        $results = Resultat::where('athlete_id', $athlete->id)
            ->with('epreuve')
            ->get()
            ->map(function ($r) {
                return [
                    'epreuve' => $r->epreuve->nom,
                    'rang' => $r->rang,
                    'performance' => $r->performance,
                    'medaille' => $r->medaille
                ];
            });

        return [
            'code' => $athlete->code,
            'nom_complet' => $athlete->prenom . ' ' . $athlete->nom,
            'pays' => $athlete->nationalite,
            'palmares' => $results->toArray()
        ];
    }
}
