<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    protected $table = 'evenements';

    protected $fillable = [
        'titre',
        'date',
        'lieu',
        'places_disponibles',
        'organisateur_id',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    // ── Relations ──────────────────────────────────────────────

    /**
     * Les réservations liées à cet événement
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'evenement_id');
    }

    /**
     * L'organisateur de l'événement
     */
    public function organisateur()
    {
        return $this->belongsTo(User::class, 'organisateur_id');
    }
}
