<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RestrictToOrganizer
 * ─────────────────────────────────────────────────────────────
 * Ce middleware vérifie que l'utilisateur authentifié possède
 * le rôle "organisateur". Si ce n'est pas le cas, il retourne
 * une réponse 403 Forbidden.
 *
 * ENREGISTREMENT dans bootstrap/app.php (Laravel 11) :
 *
 *   ->withMiddleware(function (Middleware $middleware) {
 *       $middleware->alias([
 *           'organisateur' => \App\Http\Middleware\RestrictToOrganizer::class,
 *       ]);
 *   })
 *
 * UTILISATION dans les routes :
 *
 *   Route::middleware(['auth:sanctum', 'organisateur'])->group(function () {
 *       Route::post('/evenements', [EvenementController::class, 'store']);
 *       ...
 *   });
 */
class RestrictToOrganizer
{
    public function handle(Request $request, Closure $next): Response
    {
        // L'utilisateur doit être authentifié ET avoir le rôle "organisateur"
        if (!$request->user() || $request->user()->role !== 'organisateur') {
            return response()->json([
                'message' => 'Accès réservé aux organisateurs uniquement.',
            ], 403);
        }

        return $next($request);
    }
}
