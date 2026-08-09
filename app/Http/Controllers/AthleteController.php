<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;

class AthleteController extends Controller
{
    /**
     * @OAT\Get(
     *      path="/api/athletes",
     *      operationId="getAthletesList",
     *      tags={"Athlètes"},
     *      summary="Obtenir la liste des athlètes",
     *      description="Retourne une liste paginée d'athlètes avec possibilité de filtrage.",
     *      @OAT\Parameter(
     *          name="search",
     *          in="query",
     *          description="Recherche par nom, prénom ou code",
     *          required=false,
     *          @OAT\Schema(type="string")
     *      ),
     *      @OAT\Parameter(
     *          name="sexe",
     *          in="query",
     *          description="Filtre par sexe (H ou F)",
     *          required=false,
     *          @OAT\Schema(type="string", enum={"H", "F"})
     *      ),
     *      @OAT\Response(
     *          response=200,
     *          description="Opération réussie",
     *          @OAT\JsonContent(
     *              type="array",
     *              @OAT\Items(ref="#/components/schemas/Athlete")
     *          )
     *      )
     * )
     */


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Athlete::with('discipline');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sexe')) {
            $query->where('sexe', $request->query('sexe'));
        }

        if ($request->filled('discipline_id')) {
            $query->where('discipline_id', $request->query('discipline_id'));
        }

        if ($request->filled('iso_pays')) {
            $query->where('iso_pays', $request->query('iso_pays'));
        }

        $athletes = $query->orderBy('code', 'asc')->paginate(10);

        return response()->json($athletes, 200);
    }


    /**
     * @OAT\Post(
     *      path="/api/athletes",
     *      operationId="storeAthlete",
     *      tags={"Athlètes"},
     *      summary="Créer un nouvel athlète",
     *      @OAT\RequestBody(
     *          required=true,
     *          @OAT\JsonContent(ref="#/components/schemas/Athlete")
     *      ),
     *      @OAT\Response(
     *          response=201,
     *          description="Athlète créé avec succès",
     *          @OAT\JsonContent(ref="#/components/schemas/Athlete")
     *      ),
     *      @OAT\Response(
     *          response=422,
     *          description="Données de validation invalides"
     *      )
     * )
     */


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:athletes,code',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|in:H,F',
            'date_naissance' => 'required|date',
            'iso_pays' => 'required|string|size:2',
            'nationalite' => 'required|string|max:255',
            'continent' => 'required|string|max:255',
            'discipline_id' => 'required|exists:disciplines,id',
            'taille' => 'nullable|integer',
            'poids' => 'nullable|numeric',
        ]);

        $validated['taille'] = $validated['taille'] ?? null;
        $validated['poids'] = $validated['poids'] ?? null;

        $athlete = Athlete::create($validated);

        return response()->json([
            'message' => 'Athlète créé avec succès',
            'data' => $athlete->load('discipline')
        ], 201);
    }

    /**
     * Display the specified resource.
     */

    public function show($id)
    {
        $athlete = Athlete::with('discipline', 'resultats.epreuve')->findOrFail($id);
        return response()->json($athlete, 200);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        $athlete = Athlete::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|required|string|unique:athletes,code,' . $id,
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'sexe' => 'sometimes|required|in:H,F',
            'date_naissance' => 'sometimes|required|date',
            'iso_pays' => 'sometimes|required|string|size:2',
            'nationalite' => 'sometimes|required|string|max:255',
            'continent' => 'sometimes|required|string|max:255',
            'discipline_id' => 'sometimes|required|exists:disciplines,id',
            'taille' => 'nullable|integer',
            'poids' => 'nullable|numeric',
        ]);

        $athlete->update($validated);

        return response()->json([
            'message' => 'Athlète mis à jour avec succès',
            'data' => $athlete->load('discipline')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $athlete = Athlete::findOrFail($id);
        $athlete->delete();

        return response()->json(['message' => 'Athlète supprimé avec succès'], 200);
    }
}
