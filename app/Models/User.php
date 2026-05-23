<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nom',
        'email',
        'mot_de_passe',
        'role',
    ];

    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    /**
     * Laravel utilise 'password' par défaut — on mappe vers 'mot_de_passe'
     */
    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }

    // ── Relations ──────────────────────────────────────────────

    /**
     * Les réservations faites par cet utilisateur
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'utilisateur_id');
    }

    /**
     * Les événements organisés par cet utilisateur (si organisateur)
     */
    public function evenements()
    {
        return $this->hasMany(Evenement::class, 'organisateur_id');
    }

    // ── Helpers ────────────────────────────────────────────────

    public function isOrganisateur(): bool
    {
        return $this->role === 'organisateur';
    }
}
