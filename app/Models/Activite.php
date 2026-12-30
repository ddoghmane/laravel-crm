<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activite extends Model
{
    use HasFactory;

    public const TYPES = [
        'appel',
        'email',
        'rendez-vous',
        'tache',
    ];

    public const PRIORITES = [
        'basse',
        'normale',
        'haute',
    ];

    public const STATUTS = [
        'a_faire',
        'terminee',
        'annulee',
    ];

    protected $fillable = [
        'prospect_id',
        'client_id',
        'type',
        'titre',
        'description',
        'date_echeance',
        'priorite',
        'statut',
        'terminee_at',
    ];

    protected $casts = [
        'date_echeance' => 'datetime',
        'terminee_at' => 'datetime',
    ];

    public function prospect(): BelongsTo
    {
        return $this->belongsTo(Prospect::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function estEnRetard(): bool
    {
        return $this->statut === 'a_faire'
            && $this->date_echeance->isPast();
    }
}
