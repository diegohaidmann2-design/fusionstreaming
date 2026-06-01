<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configure prefetch only for production
        if (app()->environment('production')) {
            Vite::prefetch(concurrency: 2);
        }
        
        // Configure for Replit environment
        if (isset($_SERVER['HTTP_HOST']) && (str_contains($_SERVER['HTTP_HOST'], 'replit.dev') || str_contains($_SERVER['HTTP_HOST'], 'repl.co'))) {
            // Configure proxy trust
            $this->configureTrustedProxies();
        }
        
        // Force HTTPS when request comes via HTTPS
        // Handles multiple scenarios:
        // 1. X-Forwarded-Proto header (normalizes comma-separated values and case)
        // 2. Laravel's isSecure() method (fallback when header is missing)
        // 3. Production environment (final fallback)
        if ($this->shouldForceHttps()) {
            URL::forceScheme('https');
        }
        
        // Brazilian Portuguese locale for Carbon dates
        \Carbon\Carbon::setLocale('pt_BR');
        
        // Set default string length for MySQL compatibility
        \Illuminate\Database\Schema\Builder::defaultStringLength(191);
        
        // Development environment optimizations
        if (app()->environment(['development', 'local'])) {
            // Enable query logging in development
            DB::enableQueryLog();
        }
    }
    
    /**
     * Determine if HTTPS should be forced
     * Handles various proxy configurations and edge cases
     */
    private function shouldForceHttps(): bool
    {
        // Check X-Forwarded-Proto header (with normalization)
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'];
            
            // Normalize: split by comma (in case of multiple proxies), lowercase, and check
            $protocols = array_map('trim', explode(',', strtolower($proto)));
            
            if (in_array('https', $protocols)) {
                return true;
            }
        }
        
        // Fallback: Check if Laravel detects the request as secure
        if (request()->isSecure()) {
            return true;
        }
        
        // Final fallback: Force HTTPS in production environment
        if (app()->environment('production')) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Configure trusted proxies for Replit environment
     */
    private function configureTrustedProxies(): void
    {
        request()->setTrustedProxies(['*'], 
            \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO
        );
    }
}
