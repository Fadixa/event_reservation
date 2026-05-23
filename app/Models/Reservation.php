<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';

    protected $fillable = [
        'evenement_id',
        'utilisateur_id',
        'date_reservation',
        'statut',
    ];

    protected $casts = [
        'date_reservation' => 'datetime',
    ];

    // ── Relations ──────────────────────────────────────────────

    /**
     * L'événement concerné
     */
    public function evenement()
    {
        return $this->belongsTo(Evenement::class, 'evenement_id');
    }

    /**
     * L'utilisateur qui a réservé
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}
