<?php

namespace Database\Seeders;

use App\Models\Evenement;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Utilisateurs ──────────────────────────────────────────
        $org = User::create([
            'nom'          => 'Organisateur Test',
            'email'        => 'organisateur@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role'         => 'organisateur',
        ]);

        $u1 = User::create([
            'nom'          => 'Utilisateur Test',
            'email'        => 'utilisateur@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role'         => 'utilisateur',
        ]);

        $u2 = User::create([
            'nom'          => 'Sara Alaoui',
            'email'        => 'sara@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role'         => 'utilisateur',
        ]);

        $u3 = User::create([
            'nom'          => 'Youssef Benali',
            'email'        => 'youssef@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role'         => 'utilisateur',
        ]);

        // ── Événements ────────────────────────────────────────────
        $ev1 = Evenement::create([
            'titre'              => 'Conférence Laravel 2025',
            'lieu'               => 'Casablanca',
            'date'               => Carbon::now()->addDays(10),
            'places_disponibles' => 100,
            'organisateur_id'    => $org->id,
        ]);

        $ev2 = Evenement::create([
            'titre'              => 'Hackathon Web Maroc',
            'lieu'               => 'Rabat',
            'date'               => Carbon::now()->addDays(20),
            'places_disponibles' => 50,
            'organisateur_id'    => $org->id,
        ]);

        $ev3 = Evenement::create([
            'titre'              => 'Workshop React & Node.js',
            'lieu'               => 'Tanger',
            'date'               => Carbon::now()->addDays(5),
            'places_disponibles' => 30,
            'organisateur_id'    => $org->id,
        ]);

        $ev4 = Evenement::create([
            'titre'              => 'Forum DevOps & Cloud',
            'lieu'               => 'Marrakech',
            'date'               => Carbon::now()->addDays(15),
            'places_disponibles' => 80,
            'organisateur_id'    => $org->id,
        ]);

        // ── Réservations ──────────────────────────────────────────
        // utilisateur@test.com
        Reservation::create(['evenement_id' => $ev1->id, 'utilisateur_id' => $u1->id, 'date_reservation' => Carbon::now(),              'statut' => 'en_attente']);
        Reservation::create(['evenement_id' => $ev2->id, 'utilisateur_id' => $u1->id, 'date_reservation' => Carbon::now()->subDays(3),  'statut' => 'confirme']);
        Reservation::create(['evenement_id' => $ev3->id, 'utilisateur_id' => $u1->id, 'date_reservation' => Carbon::now()->subDays(1),  'statut' => 'annule']);

        // sara@test.com
        Reservation::create(['evenement_id' => $ev1->id, 'utilisateur_id' => $u2->id, 'date_reservation' => Carbon::now()->subDays(2),  'statut' => 'confirme']);
        Reservation::create(['evenement_id' => $ev4->id, 'utilisateur_id' => $u2->id, 'date_reservation' => Carbon::now(),              'statut' => 'en_attente']);

        // youssef@test.com
        Reservation::create(['evenement_id' => $ev2->id, 'utilisateur_id' => $u3->id, 'date_reservation' => Carbon::now()->subDays(5),  'statut' => 'confirme']);
        Reservation::create(['evenement_id' => $ev3->id, 'utilisateur_id' => $u3->id, 'date_reservation' => Carbon::now()->subHours(50),'statut' => 'en_attente']);
        Reservation::create(['evenement_id' => $ev4->id, 'utilisateur_id' => $u3->id, 'date_reservation' => Carbon::now()->subDays(1),  'statut' => 'annule']);
    }
}
