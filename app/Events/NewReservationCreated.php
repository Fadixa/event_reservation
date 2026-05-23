<?php

namespace App\Events;

use App\Models\Reservation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * NewReservationCreated
 * ─────────────────────────────────────────────────────────────
 * Événement broadcasté via Laravel Echo / Pusher en temps réel.
 * Les organisateurs écoutent le canal "organisateurs" et reçoivent
 * une notification instantanée lors d'une nouvelle réservation.
 *
 * CONFIG dans .env :
 *   BROADCAST_DRIVER=pusher
 *   PUSHER_APP_ID=xxx
 *   PUSHER_APP_KEY=xxx
 *   PUSHER_APP_SECRET=xxx
 *   PUSHER_APP_CLUSTER=mt1
 *
 * CÔTÉ CLIENT (JavaScript avec Laravel Echo) :
 *   Echo.channel('organisateurs')
 *       .listen('NewReservationCreated', (data) => {
 *           console.log('Nouvelle réservation !', data);
 *       });
 *
 * DISPATCH dans le contrôleur :
 *   broadcast(new NewReservationCreated($reservation))->toOthers();
 */
class NewReservationCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Reservation $reservation)
    {}

    /**
     * Canal public auquel l'événement est broadcasté
     */
    public function broadcastOn(): Channel
    {
        return new Channel('organisateurs');
    }

    /**
     * Données envoyées aux clients connectés
     */
    public function broadcastWith(): array
    {
        return [
            'reservation_id'   => $this->reservation->id,
            'evenement'        => $this->reservation->evenement->titre ?? null,
            'utilisateur'      => $this->reservation->utilisateur->nom ?? null,
            'date_reservation' => $this->reservation->date_reservation,
            'statut'           => $this->reservation->statut,
        ];
    }

    /**
     * Nom de l'événement côté client
     */
    public function broadcastAs(): string
    {
        return 'NewReservationCreated';
    }
}
