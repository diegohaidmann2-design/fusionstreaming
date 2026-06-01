<?php

namespace App\Http\Middleware;

use App\Services\SecurityLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TestRateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $key = 'test_rate_limit:' . $ip;
        
        // Permitir máximo 5 tentativas por hora
        $maxAttempts = 5;
        $decayMinutes = 60;
        
        $attempts = Cache::get($key, 0);
        
        if ($attempts >= $maxAttempts) {
            SecurityLogService::logRateLimitExceeded($request, $attempts);
            return response()->json([
                'success' => false,
                'message' => 'Muitas tentativas. Tente novamente em 1 hora.'
            ], 429);
        }
        
        // Incrementar contador
        Cache::put($key, $attempts + 1, now()->addMinutes($decayMinutes));
        
        return $next($request);
    }
}