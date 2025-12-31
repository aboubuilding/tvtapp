<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Live extends Model
{
    use HasFactory;

    protected $table = 'lives';

    protected $fillable = [
        'titre',
        'url_stream',
        'date_debut',
        'date_fin',
        'etat',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'etat'       => 'integer',
    ];

    /**
     * Scope lives actifs
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }
}
