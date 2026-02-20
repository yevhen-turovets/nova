<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ApiKey;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-Api-Key');

        if (!$apiKey || !($apiKeyModel = ApiKey::where('key', $apiKey)->where('is_active', true)->first())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->attributes->set('brand_id', $apiKeyModel->brand_id);

        $allowedDomains = collect($apiKeyModel->allowed_domains)->pluck('fields.name')->toArray();
        $origin = $request->header('Origin');

        if (!empty($allowedDomains) && !in_array($origin, $allowedDomains)) {
            return response()->json(['error' => 'CORS not allowed'], 403);
        }

        $response = $next($request);

        if (!empty($allowedDomains)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, X-Api-Key');
        }

        return $response;
    }
}
