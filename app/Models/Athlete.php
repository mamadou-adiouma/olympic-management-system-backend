<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Resultat;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="Athlete",
 *     type="object",
 *     title="Athlète",
 *     required={"code", "nom", "prenom", "sexe", "iso_pays", "discipline_id"}
 * )
 */

class Athlete extends Model
{
    use HasFactory;

    /**
     * @OA\Property(property="id", type="integer", example=1)
     * @OA\Property(property="code", type="string", example="ATH-1001")
     * @OA\Property(property="nom", type="string", example="Diop")
     * @OA\Property(property="prenom", type="string", example="Amath")
     * @OA\Property(property="sexe", type="string", enum={"H", "F"}, example="H")
     * @OA\Property(property="date_naissance", type="string", format="date", example="2005-06-15")
     * @OA\Property(property="iso_pays", type="string", example="SN")
     * @OA\Property(property="nationalite", type="string", example="Sénégalaise")
     * @OA\Property(property="continent", type="string", example="Afrique")
     * @OA\Property(property="discipline_id", type="integer", example=1)
     * @OA\Property(property="taille", type="integer", example=182)
     * @OA\Property(property="poids", type="integer", example=74)
     */

    protected $fillable = [
        'code',
        'nom',
        'prenom',
        'sexe',
        'date_naissance',
        'iso_pays',
        'nationalite',
        'continent',
        'discipline_id',
        'taille',
        'poids',
    ];

    public function discipline(): BelongsTo
    {
        return $this->belongsTo(Discipline::class);
    }

    public function resultats(): HasMany
    {
        return $this->hasMany(Resultat::class);
    }
}
