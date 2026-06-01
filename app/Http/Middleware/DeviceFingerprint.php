<?php

namespace App\Http\Middleware;

use App\Services\SecurityLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeviceFingerprint
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Capturar informações do dispositivo
        $fingerprint = $this->generateFingerprint($request);
        
        // Adicionar fingerprint ao request para uso posterior
        $request->merge(['device_fingerprint' => $fingerprint]);
        
        // Detectar comportamento suspeito baseado no fingerprint
        if ($this->isSuspiciousFingerprint($fingerprint, $request)) {
            SecurityLogService::logSuspiciousActivity($request, 'Suspicious device fingerprint', [
                'fingerprint' => $fingerprint
            ]);
        }
        
        return $next($request);
    }
    
    /**
     * Gerar fingerprint do dispositivo
     */
    private function generateFingerprint(Request $request): array
    {
        $userAgent = $request->header('User-Agent', '');
        $acceptLanguage = $request->header('Accept-Language', '');
        $acceptEncoding = $request->header('Accept-Encoding', '');
        $connection = $request->header('Connection', '');
        
        return [
            'user_agent' => $userAgent,
            'accept_language' => $acceptLanguage,
            'accept_encoding' => $acceptEncoding,
            'connection' => $connection,
            'ip' => $request->ip(),
            'has_referer' => $request->hasHeader('Referer'),
            'referer' => $request->header('Referer', ''),
            'timestamp' => now()->toISOString(),
        ];
    }
    
    /**
     * Detectar fingerprint suspeito
     */
    private function isSuspiciousFingerprint(array $fingerprint, Request $request): bool
    {
        // Verificar se não tem User-Agent (muito suspeito)
        if (empty($fingerprint['user_agent'])) {
            return true;
        }
        
        // Verificar se não tem Accept-Language (suspeito)
        if (empty($fingerprint['accept_language'])) {
            return true;
        }
        
        // Verificar se não tem Referer em requisições POST (suspeito)
        if ($request->isMethod('POST') && !$fingerprint['has_referer']) {
            return true;
        }
        
        // Verificar padrões de bot no User-Agent
        $userAgentLower = strtolower($fingerprint['user_agent']);
        $suspiciousPatterns = ['curl', 'wget', 'python', 'java', 'go-http'];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (strpos($userAgentLower, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
}