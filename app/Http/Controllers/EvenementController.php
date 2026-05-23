<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    /**
     * GET /api/evenements
     */
    public function index()
    {
        return response()->json(Evenement::with('organisateur:id,nom')->paginate(10));
    }

    /**
     * POST /api/evenements — organisateurs seulement
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre'              => 'required|string|max:255',
            'date'               => 'required|date',
            'lieu'               => 'required|string|max:255',
            'places_disponibles' => 'required|integer|min:1',
        ]);

        $evenement = Evenement::create([
            'titre'              => $request->titre,
            'date'               => $request->date,
            'lieu'               => $request->lieu,
            'places_disponibles' => $request->places_disponibles,
            'organisateur_id'    => $request->user()->id,
        ]);

        return response()->json($evenement, 201);
    }

    /**
     * GET /api/evenements/{id}
     */
    public function show(Evenement $evenement)
    {
        return response()->json($evenement->load('organisateur:id,nom'));
    }

    /**
     * PUT /api/evenements/{id} — organisateurs seulement
     */
    public function update(Request $request, Evenement $evenement)
    {
        $request->validate([
            'titre'              => 'string|max:255',
            'date'               => 'date',
            'lieu'               => 'string|max:255',
            'places_disponibles' => 'integer|min:0',
        ]);

        $evenement->update($request->only(['titre', 'date', 'lieu', 'places_disponibles']));

        return response()->json($evenement);
    }

    /**
     * DELETE /api/evenements/{id} — organisateurs seulement
     */
    public function destroy(Evenement $evenement)
    {
        $evenement->delete();
        return response()->json(['message' => 'Événement supprimé.']);
    }
}
