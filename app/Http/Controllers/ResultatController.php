<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use App\Models\Resultat;
use Illuminate\Http\Request;

class ResultatController extends Controller
{
    public function index()
    {
        $resultats = Resultat::with(['epreuve.discipline', 'athlete'])
            ->get()
            ->groupBy('epreuve_id');

        return response()->json($resultats, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string',
            'epreuve_id' => 'required|exists:epreuves,id',
            'athlete_id' => 'required|exists:athletes,id',
            'rang' => 'required|integer|min:1',
            'performance' => 'required|string',
            'medaille' => 'required|in:OR,ARGENT,BRONZE,AUCUNE',
            'est_record_mondial' => 'nullable|boolean',
            'est_record_olympique' => 'nullable|boolean',
        ]);

        $resultat = Resultat::create($validated);

        // Passer l'épreuve au statut "Terminé" si médailles enregistrées
        $epreuve = Epreuve::find($validated['epreuve_id']);
        if ($epreuve && $epreuve->statut !== 'Terminé') {
            $epreuve->update(['statut' => 'Terminé']);
        }

        return response()->json([
            'message' => 'Résultat et médaille enregistrés avec succès',
            'data' => $resultat->load(['epreuve', 'athlete'])
        ], 201);
    }

    public function getPodiumByEpreuve($epreuveId)
    {
        $podium = Resultat::where('epreuve_id', $epreuveId)
            ->whereIn('medaille', ['OR', 'ARGENT', 'BRONZE'])
            ->with('athlete')
            ->orderBy('rang', 'asc')
            ->get();

        return response()->json($podium, 200);
    }
}
