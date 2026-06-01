<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Adicionar headers CORS para assets e recursos estáticos
        if ($this->shouldAddCorsHeaders($request)) {
            $response->headers->set('Access-Control-Allow-Origin', '*');
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, X-CSRF-TOKEN');
            $response->headers->set('Access-Control-Allow-Credentials', 'false');
        }

        // Handle preflight requests
        if ($request->getMethod() === 'OPTIONS') {
            $response->setStatusCode(200);
        }

        return $response;
    }

    /**
     * Determina se deve adicionar headers CORS
     */
    private function shouldAddCorsHeaders(Request $request): bool
    {
        $path = $request->path();
        
        // Adicionar CORS para assets, build e recursos estáticos
        return str_starts_with($path, 'build/') ||
               str_starts_with($path, 'assets/') ||
               str_starts_with($path, 'images/') ||
               str_contains($path, '.js') ||
               str_contains($path, '.css') ||
               str_contains($path, '.webp') ||
               str_contains($path, '.jpg') ||
               str_contains($path, '.png') ||
               str_contains($path, '.svg');
    }
}