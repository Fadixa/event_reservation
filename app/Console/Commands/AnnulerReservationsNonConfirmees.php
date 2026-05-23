<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * AnnulerReservationsNonConfirmees
 * ─────────────────────────────────────────────────────────────
 * Commande Artisan qui annule automatiquement toutes les
 * réservations dont le statut est "en_attente" depuis plus
 * de 48 heures.
 *
 * EXÉCUTER MANUELLEMENT :
 *   php artisan reservations:annuler-non-confirmees
 *
 * PLANIFICATION QUOTIDIENNE dans bootstrap/app.php (Laravel 11) :
 *
 *   ->withSchedule(function (Schedule $schedule) {
 *       $schedule->command('reservations:annuler-non-confirmees')
 *                ->daily();
 *   })
 *
 * Puis activer le cron sur le serveur :
 *   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
 */
class AnnulerReservationsNonConfirmees extends Command
{
    protected $signature   = 'reservations:annuler-non-confirmees';
    protected $description = 'Annule les réservations en attente depuis plus de 48 heures';

    public function handle(): int
    {
        $limite = Carbon::now()->subHours(48);

        $count = Reservation::where('statut', 'en_attente')
            ->where('created_at', '<', $limite)
            ->update(['statut' => 'annule']);

        $this->info("$count réservation(s) annulée(s) avec succès.");

        return Command::SUCCESS;
    }
}
