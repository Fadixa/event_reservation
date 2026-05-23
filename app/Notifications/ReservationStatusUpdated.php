<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * ReservationStatusUpdated
 * ─────────────────────────────────────────────────────────────
 * Notification envoyée à l'utilisateur lorsque le statut de
 * sa réservation change (confirmé / annulé).
 *
 * Canaux : mail + base de données (table notifications)
 *
 * UTILISATION dans le contrôleur :
 *   $reservation->utilisateur->notify(new ReservationStatusUpdated($reservation));
 */
class ReservationStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public Reservation $reservation)
    {}

    /**
     * Canaux de livraison de la notification
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Contenu de l'e-mail
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statut    = $this->reservation->statut;
        $evenement = $this->reservation->evenement->titre ?? 'votre événement';

        $label = match ($statut) {
            'confirme' => 'confirmée ✅',
            'annule'   => 'annulée ❌',
            default    => 'mise à jour',
        };

        return (new MailMessage)
            ->subject("Votre réservation a été $label")
            ->greeting("Bonjour {$notifiable->nom},")
            ->line("Votre réservation pour **$evenement** a été **$label**.")
            ->line("Statut actuel : **$statut**")
            ->action('Voir mes réservations', url('/api/reservations'))
            ->line('Merci d\'utiliser notre plateforme !');
    }

    /**
     * Données stockées en base (table notifications)
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'reservation_id' => $this->reservation->id,
            'evenement'      => $this->reservation->evenement->titre ?? null,
            'statut'         => $this->reservation->statut,
            'message'        => "Votre réservation est maintenant : {$this->reservation->statut}",
        ];
    }
}
