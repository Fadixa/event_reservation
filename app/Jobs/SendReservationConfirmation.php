<?php

namespace App\Jobs;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * SendReservationConfirmation
 * ─────────────────────────────────────────────────────────────
 * Job asynchrone exécuté en arrière-plan (queue: database).
 * Il envoie un e-mail de confirmation à l'utilisateur après
 * qu'il a créé une réservation.
 *
 * DISPATCH dans le contrôleur :
 *   SendReservationConfirmation::dispatch($reservation);
 *
 * LANCER LE WORKER :
 *   php artisan queue:work
 */
class SendReservationConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
        $this->onQueue('default');
    }

    public function handle(): void
    {
        $reservation = $this->reservation->load(['utilisateur', 'evenement']);
        $user        = $reservation->utilisateur;
        $evenement   = $reservation->evenement;

        // Envoi de l'email (visible dans storage/logs/laravel.log si MAIL_MAILER=log)
        Mail::send(
            'emails.confirmation_reservation',
            compact('reservation', 'user', 'evenement'),
            function ($mail) use ($user) {
                $mail->to($user->email, $user->nom)
                     ->subject('Confirmation de votre réservation');
            }
        );
    }
}
