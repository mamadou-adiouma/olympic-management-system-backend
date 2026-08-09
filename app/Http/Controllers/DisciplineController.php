<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Discipline;
use Illuminate\Http\Request;

class DisciplineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $disciplines = Discipline::withCount(['epreuves', 'athletes'])->get();
        return response()->json($disciplines, 200);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:disciplines,code',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'required|string|max:255',
            'lieu' => 'required|string|max:255',
            'statut' => 'required|in:Actif,Terminé,Inactif',
        ]);

        $discipline = Discipline::create($validated);

        return response()->json([
            'message' => 'Discipline créée avec succès',
            'data' => $discipline
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $discipline = Discipline::withCount(['epreuves', 'athletes'])->findOrFail($id);
        return response()->json($discipline, 200);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        $discipline = Discipline::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|required|string|unique:disciplines,code,' . $id,
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'sometimes|required|string|max:255',
            'lieu' => 'sometimes|required|string|max:255',
            'statut' => 'sometimes|required|in:Actif,Terminé,Inactif',
        ]);

        $discipline->update($validated);

        return response()->json([
            'message' => 'Discipline mise à jour avec succès',
            'data' => $discipline
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $discipline = Discipline::findOrFail($id);
        $discipline->delete();

        return response()->json(['message' => 'Discipline supprimée avec succès'], 200);
    }

    public function getAthletes($id)
    {
        $discipline = Discipline::findOrFail($id);
        $athletes = $discipline->athletes()->get();

        return response()->json([
            'discipline' => $discipline->nom,
            'total' => $athletes->count(),
            'athletes' => $athletes
        ], 200);
    }
}
