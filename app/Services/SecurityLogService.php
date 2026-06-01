<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class SecurityLogService
{
    /**
     * Log de tentativa de bot detectada
     */
    public static function logBotAttempt(Request $request, string $reason = '')
    {
        Log::channel('security')->warning('Bot attempt detected', [
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'reason' => $reason,
            'timestamp' => now()->toISOString(),
        ]);
    }
    
    /**
     * Log de rate limiting atingido
     */
    public static function logRateLimitExceeded(Request $request, int $attempts)
    {
        Log::channel('security')->warning('Rate limit exceeded', [
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'url' => $request->fullUrl(),
            'attempts' => $attempts,
            'timestamp' => now()->toISOString(),
        ]);
    }
    
    /**
     * Log de tentativa de acesso suspeito
     */
    public static function logSuspiciousActivity(Request $request, string $activity, array $data = [])
    {
        Log::channel('security')->warning('Suspicious activity detected', array_merge([
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'url' => $request->fullUrl(),
            'activity' => $activity,
            'timestamp' => now()->toISOString(),
        ], $data));
    }
    
    /**
     * Log de solicitação de teste bem-sucedida
     */
    public static function logTestRequest(Request $request, array $data = [])
    {
        Log::channel('security')->info('Test request created', array_merge([
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'timestamp' => now()->toISOString(),
        ], $data));
    }
}