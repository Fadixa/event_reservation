<?php

namespace App\Http\Controllers;

use App\Events\NewReservationCreated;
use App\Jobs\SendReservationConfirmation;
use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use App\Models\Evenement;
use App\Notifications\ReservationStatusUpdated;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $sortBy    = in_array($request->sort, ['date_reservation', 'statut']) ? $request->sort : 'date_reservation';
        $sortOrder = $request->order === 'desc' ? 'desc' : 'asc';

        $reservations = Reservation::with('evenement:id,titre')
            ->orderBy($sortBy, $sortOrder)
            ->paginate(10);

        return response()->json($reservations);
    }

    public function store(ReservationRequest $request)
    {
        $reservation = Reservation::create([
            'evenement_id'     => $request->evenement_id,
            'utilisateur_id'   => $request->user()->id,
            'date_reservation' => $request->date_reservation,
            'statut'           => 'en_attente',
        ]);

        $reservation->load(['evenement', 'utilisateur']);

        try {
            SendReservationConfirmation::dispatch($reservation);
        } catch (\Exception $e) {}

        try {
            broadcast(new NewReservationCreated($reservation))->toOthers();
        } catch (\Exception $e) {}

        return response()->json($reservation, 201);
    }

    public function show(Reservation $reservation)
    {
        return response()->json($reservation->load(['evenement', 'utilisateur']));
    }

    public function updateStatut(Request $request, Reservation $reservation)
    {
        $request->validate([
            'statut' => 'required|in:confirme,annule',
        ]);

        $reservation->update(['statut' => $request->statut]);
        $reservation->load(['utilisateur', 'evenement']);

        // Notification dans try/catch pour éviter le 500
        try {
            $reservation->utilisateur->notify(new ReservationStatusUpdated($reservation));
        } catch (\Exception $e) {}

        return response()->json($reservation);
    }

    public function mesReservations(Request $request)
    {
        $reservations = $request->user()
            ->reservations()
            ->with('evenement:id,titre,date,lieu')
            ->get();

        return response()->json($reservations);
    }

    public function dashboard()
    {
        return response()->json([
            'total_reservations'      => Reservation::count(),
            'reservations_confirmees' => Reservation::where('statut', 'confirme')->count(),
            'reservations_annulees'   => Reservation::where('statut', 'annule')->count(),
            'reservations_en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'places_disponibles'      => Evenement::sum('places_disponibles'),
        ]);
    }
}
