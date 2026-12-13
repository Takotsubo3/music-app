<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('x-api-key');

        if (! $key) {
            return response()->json(['message' => 'Clé API manquante.'], 401);
        }

        $apiKey = ApiKey::where('key', hash('sha256', $key))->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Clé API invalide.'], 401);
        }

        Auth::setUser($apiKey->user);

        return $next($request);
    }
}
