<?php

namespace App\Services;

use App\Models\Athlete;
use App\Models\Resultat;

class OlympicSoapService
{
    public function getAthleteHistory(string $codeAthlete): array
    {
        $codeAthlete = trim($codeAthlete);

        if ($codeAthlete === '') {
            throw new \InvalidArgumentException('Le code de l\'athlète est requis.');
        }

        $athlete = Athlete::where('code', $codeAthlete)->first();

        if (! $athlete) {
            return [
                'code' => null,
                'nom_complet' => null,
                'pays' => null,
                'palmares' => [],
                'error' => 'Athlète non trouvé',
            ];
        }

        $palmares = Resultat::where('athlete_id', $athlete->id)
            ->with('epreuve')
            ->orderBy('created_at')
            ->get()
            ->map(function ($resultat) {
                return [
                    'epreuve' => $resultat->epreuve?->nom ?? 'Inconnue',
                    'rang' => (int) ($resultat->rang ?? 0),
                    'performance' => $resultat->performance,
                    'medaille' => $resultat->medaille,
                ];
            })
            ->toArray();

        return [
            'code' => $athlete->code,
            'nom_complet' => trim($athlete->prenom . ' ' . $athlete->nom),
            'pays' => $athlete->nationalite ?? $athlete->iso_pays,
            'palmares' => $palmares,
        ];
    }
}
