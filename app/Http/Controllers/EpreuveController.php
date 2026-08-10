<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use Illuminate\Http\Request;

class EpreuveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Epreuve::with('discipline');

        if ($request->filled('date')) {
            $query->whereDate('date_epreuve', $request->query('date'));
        }

        if ($request->filled('discipline_id')) {
            $query->where('discipline_id', $request->query('discipline_id'));
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->query('statut'));
        }

        $epreuves = $query->orderBy('date_epreuve', 'asc')
            ->orderBy('heure_epreuve', 'asc')
            ->paginate(10);

        return response()->json($epreuves, 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:epreuves,code',
            'nom' => 'required|string|max:255',
            'discipline_id' => 'required|exists:disciplines,id',
            'sexe' => 'required|in:H,F,Mixte',
            'date_epreuve' => 'required|date',
            'heure_epreuve' => 'required',
            'lieu' => 'required|string|max:255',
            'nb_inscrits' => 'required|integer|min:1',
            'statut' => 'required|in:Programmé,En cours,Terminé,Annulé',
        ]);

        $epreuve = Epreuve::create($validated);

        return response()->json([
            'message' => 'Épreuve planifiée avec succès',
            'data' => $epreuve->load('discipline')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $epreuve = Epreuve::with('discipline', 'resultats.athlete')->findOrFail($id);
        return response()->json($epreuve, 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $epreuve = Epreuve::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|required|string|unique:epreuves,code,' . $id,
            'nom' => 'sometimes|required|string|max:255',
            'discipline_id' => 'sometimes|required|exists:disciplines,id',
            'sexe' => 'sometimes|required|in:H,F,Mixte',
            'date_epreuve' => 'sometimes|required|date',
            'heure_epreuve' => 'sometimes|required',
            'lieu' => 'sometimes|required|string|max:255',
            'nb_inscrits' => 'sometimes|required|integer|min:1',
            'statut' => 'sometimes|required|in:Programmé,En cours,Terminé,Annulé',
        ]);

        $epreuve->update($validated);

        return response()->json([
            'message' => 'Épreuve mise à jour avec succès',
            'data' => $epreuve->load('discipline')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $epreuve = Epreuve::findOrFail($id);
        $epreuve->delete();

        return response()->json(['message' => 'Épreuve supprimée avec succès'], 200);
    }
}
