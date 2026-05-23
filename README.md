# 🎟️ Event Reservation — Laravel 11

Application de gestion de réservations d'événements.
**Module 201 — Développement BackEnd — Contrôle Num 3 (V2)**

---

## 📦 Prérequis

| Outil | Version |
|-------|---------|
| PHP | >= 8.2 |
| Composer | >= 2.x |
| MySQL | >= 8.0 |
| Node.js | >= 18.x (optionnel pour Pusher) |

---

## 🚀 Installation pas à pas

### 1. Créer un projet Laravel propre

```bash
composer create-project laravel/laravel event-reservation
cd event-reservation
```

### 2. Copier les fichiers du projet

Copie **tous les dossiers** de cette archive dans le dossier Laravel créé ci-dessus :

```
app/
bootstrap/app.php
database/
resources/
routes/api.php
```

### 3. Installer les dépendances

```bash
composer require laravel/sanctum pusher/pusher-php-server
```

### 4. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Modifier `.env` :

```env
DB_DATABASE=event_reservation
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=your_id
PUSHER_APP_KEY=your_key
PUSHER_APP_SECRET=your_secret
PUSHER_APP_CLUSTER=mt1

MAIL_MAILER=log
```

### 5. Créer la base de données

```sql
CREATE DATABASE event_reservation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Lancer les migrations et le seeder

```bash
php artisan migrate
php artisan db:seed
```

### 7. Démarrer le serveur

```bash
php artisan serve
```

→ API disponible sur **http://localhost:8000/api**

---

## ▶️ Lancer le worker de queue (Jobs)

Dans un **2ème terminal** :

```bash
php artisan queue:work
```

---

## 📡 Endpoints API

| Méthode | Route | Auth | Rôle |
|---------|-------|------|------|
| POST | `/api/register` | ❌ | — |
| POST | `/api/login` | ❌ | — |
| POST | `/api/logout` | ✅ | — |
| GET | `/api/evenements` | ✅ | — |
| GET | `/api/evenements/{id}` | ✅ | — |
| POST | `/api/evenements` | ✅ | organisateur |
| PUT | `/api/evenements/{id}` | ✅ | organisateur |
| DELETE | `/api/evenements/{id}` | ✅ | organisateur |
| GET | `/api/reservations` | ✅ | — |
| POST | `/api/reservations` | ✅ | — |
| GET | `/api/reservations/{id}` | ✅ | — |
| GET | `/api/mes-reservations` | ✅ | — |
| PUT | `/api/reservations/{id}/statut` | ✅ | organisateur |
| GET | `/api/dashboard` | ✅ | — |

**Tri et pagination** :
```
GET /api/reservations?sort=date_reservation&order=asc
GET /api/reservations?sort=statut&order=desc
```

---

## 🔑 Authentification

Toutes les routes protégées nécessitent un **Bearer Token** dans le header :

```
Authorization: Bearer {token}
```

Le token est retourné à la connexion (`/api/login`).

---

## 🧪 Comptes de test (après seeder)

| Email | Mot de passe | Rôle |
|-------|-------------|------|
| `organisateur@test.com` | `password` | organisateur |
| `utilisateur@test.com` | `password` | utilisateur |

---

## ⚙️ Fonctionnalités implémentées

| # | Fonctionnalité | Fichier |
|---|----------------|---------|
| 1 | **Middleware** RestrictToOrganizer | `app/Http/Middleware/RestrictToOrganizer.php` |
| 2 | **Eloquent** relations User/Evenement/Reservation | `app/Models/*.php` |
| 3 | **Validation** ReservationRequest | `app/Http/Requests/ReservationRequest.php` |
| 4 | **Job** SendReservationConfirmation | `app/Jobs/SendReservationConfirmation.php` |
| 5 | **Notification** ReservationStatusUpdated | `app/Notifications/ReservationStatusUpdated.php` |
| 6 | **Broadcasting** NewReservationCreated | `app/Events/NewReservationCreated.php` |
| 7 | **Command** reservations:annuler-non-confirmees | `app/Console/Commands/AnnulerReservationsNonConfirmees.php` |
| 8 | **Accès protégé** auth:sanctum + organisateur | `routes/api.php` |
| 9 | **Pagination & tri** | `ReservationController@index` |
| 10 | **Dashboard JSON** | `ReservationController@dashboard` |

---

## 🕐 Planification (Scheduler)

La commande est planifiée **quotidiennement** dans `bootstrap/app.php`.

Ajouter le cron sur le serveur :

```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

Tester manuellement :
```bash
php artisan reservations:annuler-non-confirmees
```

---

## 📺 Broadcasting avec Pusher

1. Créer un compte sur [pusher.com](https://pusher.com) (gratuit)
2. Créer une app → copier les clés dans `.env`
3. Côté client JavaScript :

```javascript
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
});

Echo.channel('organisateurs')
    .listen('NewReservationCreated', (data) => {
        console.log('Nouvelle réservation !', data);
    });
```

---

## 📂 Structure du projet

```
app/
├── Console/Commands/
│   └── AnnulerReservationsNonConfirmees.php
├── Events/
│   └── NewReservationCreated.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── EvenementController.php
│   │   └── ReservationController.php
│   ├── Middleware/
│   │   └── RestrictToOrganizer.php
│   └── Requests/
│       └── ReservationRequest.php
├── Jobs/
│   └── SendReservationConfirmation.php
├── Models/
│   ├── Evenement.php
│   ├── Reservation.php
│   └── User.php
└── Notifications/
    └── ReservationStatusUpdated.php

bootstrap/
└── app.php

database/
├── migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_evenements_table.php
│   ├── ..._create_reservations_table.php
│   └── ..._create_support_tables.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/emails/
└── confirmation_reservation.blade.php

routes/
└── api.php
```
