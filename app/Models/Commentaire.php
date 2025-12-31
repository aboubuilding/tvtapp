<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    use HasFactory;

    protected $table = 'commentaires';

    protected $fillable = [
        'contenu',
        'date_commentaire',
        'etat',
    ];

    protected $casts = [
        'etat' => 'integer',
        'date_commentaire' => 'datetime',
    ];

    /**
     * Scope commentaires actifs
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }
}
