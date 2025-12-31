<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateurs';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'mot_de_passe',
        'photo',
        'statut',
        'etat',
    ];

    protected $hidden = [
        'mot_de_passe',
    ];

    protected $casts = [
        'statut' => 'integer',
        'etat' => 'integer',
    ];

    /**
     * Scope utilisateurs actifs
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }
}
