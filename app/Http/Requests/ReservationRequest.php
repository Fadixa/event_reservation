<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ReservationRequest — Validation de la création d'une réservation
 *
 * Règles :
 *  - evenement_id : requis + doit exister dans la table 'evenements'
 *  - date_reservation : requise + doit être une date valide (format Y-m-d H:i:s)
 */
class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // L'accès est contrôlé par auth:sanctum dans les routes
    }

    public function rules(): array
    {
        return [
            'evenement_id'     => ['required', 'integer', 'exists:evenements,id'],
            'date_reservation' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'evenement_id.required' => "L'identifiant de l'événement est obligatoire.",
            'evenement_id.exists'   => "Cet événement n'existe pas.",
            'date_reservation.required' => 'La date de réservation est obligatoire.',
            'date_reservation.date'     => 'La date de réservation doit être une date valide.',
        ];
    }
}
