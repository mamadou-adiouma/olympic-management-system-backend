<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EpreuveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Epreuve::with(['discipline', 'resultats']);

        if ($request->filled('date')) {
            $query->whereDate('date_epreuve', $request->query('date'));
        }

        if ($request->filled('discipline_id')) {
            $query->where('discipline_id', $request->query('discipline_id'));
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->query('statut'));
        }

        if ($request->filled('sexe')) {
            $query->where('sexe', $request->query('sexe'));
        }

        $epreuves = $query->orderBy('date_epreuve', 'asc')
            ->orderBy('heure_epreuve', 'asc')
            ->paginate(10);

        return response()->json($epreuves, 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    protected function normalizeStatut(string $statut): string
    {
        $value = trim($statut);

        return match ($value) {
            'Annulé', 'Annuléé', 'Annulée' => 'Annulé',
            default => $value,
        };
    }

    protected function ensureUniqueSameDay(array $data, ?int $ignoreId = null): void
    {
        if (empty($data['nom']) || empty($data['date_epreuve']) || empty($data['discipline_id'])) {
            return;
        }

        $nomBase = strtolower(trim(preg_replace('/\s+/', ' ', $data['nom'])));
        $nomNormalized = preg_replace('/[^a-z0-9]+/', '', $nomBase);

        $query = Epreuve::query()
            ->where('discipline_id', $data['discipline_id'])
            ->whereDate('date_epreuve', $data['date_epreuve']);

        if (isset($data['sexe'])) {
            $query->where('sexe', $data['sexe']);
        }

        if ($ignoreId) {
            $query->whereKeyNot($ignoreId);
        }

        $existing = $query->get();

        foreach ($existing as $epreuve) {
            $existingNom = strtolower(trim(preg_replace('/\s+/', ' ', $epreuve->nom ?? '')));
            $existingNormalized = preg_replace('/[^a-z0-9]+/', '', $existingNom);

            if ($existingNormalized === $nomNormalized) {
                throw ValidationException::withMessages([
                    'date_epreuve' => ['Cette épreuve est déjà programmée pour cette date.'],
                ]);
            }
        }
    }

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
            'statut' => 'required|in:Programmé,Programmée,En cours,Terminé,Terminée,Annulé,Annulée',
        ]);

        $validated['statut'] = $this->normalizeStatut($validated['statut']);
        $this->ensureUniqueSameDay($validated);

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
            'statut' => 'sometimes|required|in:Programmé,Programmée,En cours,Terminé,Terminée,Annulé,Annulée',
        ]);

        if (isset($validated['statut'])) {
            $validated['statut'] = $this->normalizeStatut($validated['statut']);
        }

        $this->ensureUniqueSameDay($validated, $id);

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
