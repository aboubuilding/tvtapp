<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $table = 'videos';

    protected $fillable = [
        'titre',
        'desciption',
        'url_video',
        'type_video',
        'duree',
        'date_publication',
        'etat',
    ];

    protected $casts = [
        'duree' => 'float',
        'date_publication' => 'date',
        'etat' => 'integer',
    ];

    /**
     * Scope vidéos actives
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }
}
