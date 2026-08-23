<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedailleController extends Controller
{
    public function tableau(Request $request)
    {
        $sort = $request->query('sort', 'or_first');

        $stats = DB::table('athletes')
            ->leftJoin('resultats', 'athletes.id', '=', 'resultats.athlete_id')
            ->select(
                'athletes.iso_pays',
                'athletes.nationalite',
                'athletes.continent',
                DB::raw("CAST(SUM(CASE WHEN UPPER(TRIM(resultats.medaille)) = 'OR' THEN 1 ELSE 0 END) AS UNSIGNED) as `or`"),
                DB::raw("CAST(SUM(CASE WHEN UPPER(TRIM(resultats.medaille)) = 'ARGENT' THEN 1 ELSE 0 END) AS UNSIGNED) as argent"),
                DB::raw("CAST(SUM(CASE WHEN UPPER(TRIM(resultats.medaille)) = 'BRONZE' THEN 1 ELSE 0 END) AS UNSIGNED) as bronze"),
                DB::raw("CAST(COUNT(CASE WHEN UPPER(TRIM(resultats.medaille)) IN ('OR', 'ARGENT', 'BRONZE') THEN 1 END) AS UNSIGNED) as total"),
                DB::raw("CAST(SUM(CASE 
                    WHEN UPPER(TRIM(resultats.medaille)) = 'OR' THEN 7 
                    WHEN UPPER(TRIM(resultats.medaille)) = 'ARGENT' THEN 4 
                    WHEN UPPER(TRIM(resultats.medaille)) = 'BRONZE' THEN 1 
                    ELSE 0 END) AS UNSIGNED) as points")
            )
            ->groupBy('athletes.iso_pays', 'athletes.nationalite', 'athletes.continent');

        if ($sort === 'points') {
            $stats->orderByDesc('points')
                ->orderByDesc('or')
                ->orderByDesc('argent')
                ->orderByDesc('bronze')
                ->orderBy('athletes.nationalite');
        } elseif ($sort === 'total') {
            $stats->orderByDesc('total')
                ->orderByDesc('or')
                ->orderByDesc('argent')
                ->orderByDesc('bronze')
                ->orderBy('athletes.nationalite');
        } else {
            $stats->orderByDesc('or')
                ->orderByDesc('argent')
                ->orderByDesc('bronze')
                ->orderBy('athletes.nationalite');
        }

        return response()->json([
            'status' => 'success',
            'data'   => $stats->get()
        ], 200);
    }

    public function countries()
    {
        $countries = DB::table('athletes')
            ->select('iso_pays as id', 'nationalite as nom', 'iso_pays as code_iso', 'continent')
            ->whereNotNull('iso_pays')
            ->distinct()
            ->orderBy('nationalite')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $countries
        ], 200);
    }

    public function attribuer(Request $request)
    {
        $validated = $request->validate([
            'pays_id'       => 'required|string',
            'type_medaille' => 'required|string|in:OR,ARGENT,BRONZE',
            'epreuve_nom'   => 'required|string|max:255',
            'athlete_nom'   => 'nullable|string|max:255',
            'continent'     => 'required|string|in:Afrique,Amériques,Asie,Europe,Océanie',
        ]);

        $athleteNom = $validated['athlete_nom'] ?? 'Équipe ' . $validated['pays_id'];

        $athlete = DB::table('athletes')
            ->where('iso_pays', $validated['pays_id'])
            ->where('nationalite', $athleteNom)
            ->first();

        if (!$athlete) {
            $athleteId = DB::table('athletes')->insertGetId([
                'code'           => 'ATH-' . strtoupper(uniqid()),
                'nom'            => $athleteNom,
                'prenom'         => '',
                'sexe'           => 'H',
                'date_naissance' => now()->toDateString(),
                'iso_pays'       => $validated['pays_id'],
                'nationalite'    => $athleteNom,
                'continent'      => $validated['continent'],
                'discipline_id'  => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        } else {
            $athleteId = $athlete->id;

            if ($athlete->continent !== $validated['continent']) {
                DB::table('athletes')
                    ->where('id', $athleteId)
                    ->update(['continent' => $validated['continent']]);
            }
        }

        DB::table('resultats')->insert([
            'athlete_id' => $athleteId,
            'epreuve'    => $validated['epreuve_nom'],
            'medaille'   => strtoupper($validated['type_medaille']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Médaille attribuée avec succès.'
        ], 201);
    }
}
