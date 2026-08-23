<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Annotations as OA;
use OpenApi\Attributes as OAT;

/**
 * @OA\Info(
 *     title="Olympic Management System API",
 *     version="1.0.0",
 *     description="API REST pour la gestion des Jeux Olympiques de la Jeunesse de Dakar 2026.",
 *     @OA\Contact(email="contact@olympic-management-system.dev")
 * )
 * @OA\Server(url="http://localhost:8000")
 */
class DashboardController extends Controller
{
/**
 * @OAT\Get(
 *      path="/api/dashboard/stats",
 *      operationId="getDashboardStats",
 *      tags={"Dashboard"},
 *      summary="Récupérer les statistiques globales du dashboard",
 *      @OAT\Response(
 *          response=200,
 *          description="Statistiques du dashboard",
 *          @OAT\JsonContent(
 *              @OAT\Property(property="total_athletes", type="integer", example=1250),
 *              @OAT\Property(property="total_pays", type="integer", example=206),
 *              @OAT\Property(property="total_epreuves", type="integer", example=244),
 *              @OAT\Property(property="medailles_distribuees", type="object",
 *                  @OAT\Property(property="or", type="integer", example=45),
 *                  @OAT\Property(property="argent", type="integer", example=45),
 *                  @OAT\Property(property="bronze", type="integer", example=52)
 *              )
 *          )
 *      )
 * )
 */
    public function stats()
    {
        $totalAthletes = DB::table('athletes')->count();
        $athletesNouveaux = DB::table('athletes')
            ->whereDate('created_at', now()->today())
            ->count();

        $totalPays = DB::table('athletes')
            ->whereNotNull('iso_pays')
            ->where('iso_pays', '!=', '')
            ->distinct()
            ->count('iso_pays');

        if ($totalPays === 0) {
            $totalPays = DB::table('athletes')
                ->whereNotNull('nationalite')
                ->where('nationalite', '!=', '')
                ->distinct()
                ->count('nationalite');
        }

        $medaillesQuery = DB::table('resultats')
            ->selectRaw("
                SUM(CASE WHEN UPPER(TRIM(medaille)) = 'OR' THEN 1 ELSE 0 END) as total_or,
                SUM(CASE WHEN UPPER(TRIM(medaille)) = 'ARGENT' THEN 1 ELSE 0 END) as total_argent,
                SUM(CASE WHEN UPPER(TRIM(medaille)) = 'BRONZE' THEN 1 ELSE 0 END) as total_bronze,
                COUNT(CASE WHEN UPPER(TRIM(medaille)) IN ('OR', 'ARGENT', 'BRONZE') THEN 1 END) as total
            ")
            ->first();

        $medaillesOr = (int) ($medaillesQuery->total_or ?? 0);
        $medaillesArgent = (int) ($medaillesQuery->total_argent ?? 0);
        $medaillesBronze = (int) ($medaillesQuery->total_bronze ?? 0);
        $totalMedailles = (int) ($medaillesQuery->total ?? 0);

        $epreuvesAujourdhuiTotal = DB::table('epreuves')
            ->whereDate('date_epreuve', now()->today())
            ->count();

        $epreuvesEnCours = DB::table('epreuves')
            ->whereDate('date_epreuve', now()->today())
            ->whereIn('statut', ['En cours'])
            ->count();

        $epreuvesProgrammees = DB::table('epreuves')
            ->whereDate('date_epreuve', now()->today())
            ->whereIn('statut', ['Programmé', 'Programmée'])
            ->count();

        $evolution = DB::table('resultats')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%d/%m') as day"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(medaille)) = 'OR' THEN 1 ELSE 0 END) as `or`"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(medaille)) = 'ARGENT' THEN 1 ELSE 0 END) as `argent`"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(medaille)) = 'BRONZE' THEN 1 ELSE 0 END) as `bronze`")
            )
            ->whereNotNull('medaille')
            ->groupBy('day')
            ->orderBy('created_at', 'asc')
            ->take(7)
            ->get();

        $topPays = DB::table('athletes')
            ->join('resultats', 'athletes.id', '=', 'resultats.athlete_id')
            ->select(
                'athletes.nationalite as pays',
                DB::raw("SUM(CASE WHEN UPPER(TRIM(resultats.medaille)) = 'OR' THEN 1 ELSE 0 END) as `or`"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(resultats.medaille)) = 'ARGENT' THEN 1 ELSE 0 END) as `argent`"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(resultats.medaille)) = 'BRONZE' THEN 1 ELSE 0 END) as `bronze`"),
                DB::raw("SUM(CASE 
                    WHEN UPPER(TRIM(resultats.medaille)) = 'OR' THEN 7 
                    WHEN UPPER(TRIM(resultats.medaille)) = 'ARGENT' THEN 4 
                    WHEN UPPER(TRIM(resultats.medaille)) = 'BRONZE' THEN 1 
                    ELSE 0 END) as `pts`")
            )
            ->groupBy('athletes.nationalite')
            ->orderByDesc('pts')
            ->orderByDesc('or')
            ->orderByDesc('argent')
            ->orderByDesc('bronze')
            ->orderBy('athletes.nationalite')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_athletes' => $totalAthletes,
                'athletes_nouveaux_aujourdhui' => $athletesNouveaux,
                'total_pays' => $totalPays,
                'medailles_or' => $medaillesOr,
                'medailles_argent' => $medaillesArgent,
                'medailles_bronze' => $medaillesBronze,
                'total_medailles' => $totalMedailles,
                'epreuves_aujourdhui' => [
                    'total' => $epreuvesAujourdhuiTotal,
                    'en_cours' => $epreuvesEnCours,
                    'programmees' => $epreuvesProgrammees,
                ],
                'evolution_medailles' => $evolution,
                'top_pays' => $topPays,
            ]
        ], 200);
    }
}
