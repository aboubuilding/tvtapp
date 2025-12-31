<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    use HasFactory;

    protected $table = 'programmes';

    protected $fillable = [
        'titre',
        'description',
        'jour_diffusion',
        'heure_debut',
        'heure_fin',
        'type_programme',
        'etat',
    ];

    /**
     * Casts des attributs
     */
    protected $casts = [
        'type_programme' => 'integer',
        'etat' => 'integer',
    ];
}
