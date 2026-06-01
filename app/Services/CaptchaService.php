<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CaptchaService
{
    /**
     * Generate a math captcha with truly dynamic answers.
     * Returns { token, question } and stores the answer in cache for 10 minutes.
     */
    public static function generate(): array
    {
        $operation = ['+', '-', '*'][random_int(0, 2)];

        switch ($operation) {
            case '+':
                $a = random_int(2, 20);
                $b = random_int(2, 20);
                $answer = $a + $b;
                break;
            case '-':
                $a = random_int(10, 30);
                $b = random_int(1, 9);
                $answer = $a - $b;
                break;
            case '*':
            default:
                $a = random_int(2, 9);
                $b = random_int(2, 9);
                $answer = $a * $b;
                break;
        }

        $token = Str::random(40);
        Cache::put('captcha:' . $token, (string) $answer, now()->addMinutes(10));

        return [
            'token' => $token,
            'question' => "Quanto é {$a} {$operation} {$b}?",
        ];
    }

    /**
     * Verify captcha answer. Cache entry is single-use.
     */
    public static function verify(?string $token, ?string $answer): bool
    {
        if (empty($token) || $answer === null || $answer === '') {
            return false;
        }

        $correct = Cache::get('captcha:' . $token);

        if ($correct === null) {
            return false; // expired or invalid
        }

        Cache::forget('captcha:' . $token);

        return trim((string) $answer) === trim((string) $correct);
    }

    /**
     * Whether the given IP should be challenged with captcha
     * (after repeated failed attempts).
     */
    public static function requiresCaptcha(string $ip): bool
    {
        return (int) Cache::get('captcha_required:' . $ip, 0) >= 2;
    }

    public static function markSuspicious(string $ip): void
    {
        $key = 'captcha_required:' . $ip;
        $attempts = (int) Cache::get($key, 0);
        Cache::put($key, $attempts + 1, now()->addHours(1));
    }

    public static function clearSuspicious(string $ip): void
    {
        Cache::forget('captcha_required:' . $ip);
    }
}
