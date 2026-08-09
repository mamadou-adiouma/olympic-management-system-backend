<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Epreuve;

class Discipline extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'description',
        'categorie',
        'lieu',
        'statut',
    ];

    public function athletes(): HasMany
    {
        return $this->hasMany(Athlete::class);
    }

    public function epreuves(): HasMany
    {
        return $this->hasMany(Epreuve::class);
    }
}
