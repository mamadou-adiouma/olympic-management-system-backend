<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Resultat;

class Epreuve extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'discipline_id',
        'sexe',
        'date_epreuve',
        'heure_epreuve',
        'lieu',
        'nb_inscrits',
        'statut',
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
