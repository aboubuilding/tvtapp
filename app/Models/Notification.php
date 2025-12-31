<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'message',
        'type',
        'lu',
        'date_envoi',
        'etat',
    ];

    protected $casts = [
        'type'       => 'integer',
        'lu'         => 'boolean',
        'date_envoi' => 'date',
        'etat'       => 'integer',
    ];

    /**
     * Scope notifications actives
     */
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * Scope notifications non lues
     */
    public function scopeNonLues($query)
    {
        return $query->where('lu', 0);
    }
}
