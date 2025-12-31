<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emission extends Model
{
    use HasFactory;

    protected $table = 'emissions';

    protected $fillable = [
        'titre',
        'description',
        'jour_diffusion',
        'heure_debut',
        'heure_fin',
        'type_programme',
        'etat',
    ];

    protected $casts = [
        'type_programme' => 'integer',
        'etat' => 'integer',
    ];

    /**
     * Scope pour les émissions actives
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * Constantes pour le type de programme
     */
    const TYPE_EMISSION = 1;
    const TYPE_JOURNAL  = 2;
    const TYPE_FILM     = 3;
}
