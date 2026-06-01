<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class TrackVisitors
{
    public function handle(Request $request, Closure $next)
    {
        // Apenas rastrear páginas públicas (não admin, api, ou assets)
        $path = $request->path();
        
        if ($this->shouldTrack($path)) {
            try {
                $this->recordVisitor($request);
            } catch (\Exception $e) {
                Log::error('Erro ao rastrear visitante: ' . $e->getMessage());
            }
        }

        return $next($request);
    }

    private function shouldTrack($path)
    {
        // Não rastrear rotas administrativas, API, assets ou arquivos
        $excludePatterns = [
            'admin',
            'api',
            'build',
            'images',
            'favicon.ico',
            'login',
            'register',
            'password',
            'profile'
        ];

        foreach ($excludePatterns as $pattern) {
            if (str_starts_with($path, $pattern)) {
                return false;
            }
        }

        return true;
    }

    private function recordVisitor(Request $request)
    {
        $userAgent = $request->userAgent() ?: '';
        $ip = $request->ip();
        
        // Não registrar o mesmo IP na mesma página dentro de 5 minutos
        $recentVisit = Visitor::where('ip_address', $ip)
            ->where('page_visited', '/' . $request->path())
            ->where('visited_at', '>', now()->subMinutes(5))
            ->exists();

        if (!$recentVisit) {
            // Obter localização uma única vez
            $location = $this->getLocationFromIP($ip);
            
            Visitor::create([
                'ip_address' => $ip,
                'country' => $location['country'],
                'state' => $location['state'],
                'city' => $location['city'],
                'user_agent' => $userAgent,
                'device_type' => $this->getDeviceType($userAgent),
                'browser' => $this->getBrowser($userAgent),
                'os' => $this->getOS($userAgent),
                'page_visited' => '/' . $request->path(),
                'referrer' => $request->header('referer'),
                'visited_at' => now(),
            ]);
        }
    }

    private function getDeviceType($userAgent)
    {
        $userAgent = strtolower($userAgent);
        
        if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'android')) {
            return 'mobile';
        } elseif (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
            return 'tablet';
        }
        
        return 'desktop';
    }

    private function getBrowser($userAgent)
    {
        $userAgent = strtolower($userAgent);
        
        if (str_contains($userAgent, 'chrome')) {
            return 'Chrome';
        } elseif (str_contains($userAgent, 'firefox')) {
            return 'Firefox';
        } elseif (str_contains($userAgent, 'safari')) {
            return 'Safari';
        } elseif (str_contains($userAgent, 'edge')) {
            return 'Edge';
        }
        
        return 'Outro';
    }

    private function getOS($userAgent)
    {
        $userAgent = strtolower($userAgent);
        
        if (str_contains($userAgent, 'windows')) {
            return 'Windows';
        } elseif (str_contains($userAgent, 'mac')) {
            return 'macOS';
        } elseif (str_contains($userAgent, 'linux')) {
            return 'Linux';
        } elseif (str_contains($userAgent, 'android')) {
            return 'Android';
        } elseif (str_contains($userAgent, 'iphone') || str_contains($userAgent, 'ios')) {
            return 'iOS';
        }
        
        return 'Outro';
    }

    private function getLocationFromIP($ip)
    {
        // Para IPs locais ou de desenvolvimento, retornar dados padrão
        if ($ip === '127.0.0.1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return [
                'country' => 'Brasil',
                'state' => 'ES',
                'city' => 'Vitória'
            ];
        }
        
        // Verificar se a geolocalização está habilitada
        if (!env('GEOLOCATION_ENABLED', true)) {
            return [
                'country' => 'Brasil',
                'state' => 'ES',
                'city' => 'Vitória'
            ];
        }
        
        try {
            $apiUrl = env('GEOLOCATION_API_URL', 'http://ip-api.com/json');
            $timeout = env('GEOLOCATION_TIMEOUT', 5);
            
            // Usar Laravel HTTP Client com timeout
            $response = Http::timeout($timeout)
                ->get("{$apiUrl}/{$ip}", [
                    'fields' => 'status,country,regionName,city'
                ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if ($data && $data['status'] === 'success') {
                    return [
                        'country' => $data['country'] ?? 'Brasil',
                        'state' => $data['regionName'] ?? 'ES',
                        'city' => $data['city'] ?? 'Vitória'
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::warning('Erro ao obter geolocalização para IP ' . $ip . ': ' . $e->getMessage());
        }
        
        // Fallback para dados padrão em caso de erro
        return [
            'country' => 'Brasil',
            'state' => 'ES', 
            'city' => 'Vitória'
        ];
    }
    

}