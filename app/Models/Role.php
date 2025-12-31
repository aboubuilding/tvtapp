<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'nom_role',
        'desciption',
        'etat',
    ];

    protected $casts = [
        'etat' => 'integer',
    ];

    /**
     * Scope pour les rôles actifs
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }
}
