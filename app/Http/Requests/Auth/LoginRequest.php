<?php

namespace App\Http\Requests\Auth;

use App\Services\CaptchaService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'captcha_token' => ['required', 'string'],
            'captcha_answer' => ['required', 'string', 'max:10'],
            // Honeypot — must remain empty.
            'website' => ['nullable', 'size:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'captcha_token.required' => 'Desafio anti-bot ausente. Recarregue a página.',
            'captcha_answer.required' => 'Resolva o desafio anti-bot para continuar.',
        ];
    }

    /**
     * Run anti-bot checks BEFORE attempting authentication.
     */
    protected function prepareForValidation(): void
    {
        // Honeypot tripwire: bots fill hidden fields.
        if ($this->filled('website')) {
            abort(422, 'Requisição bloqueada.');
        }
    }

    /**
     * Attempt to authenticate the request's credentials.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Anti-bot challenge MUST be solved every login attempt.
        if (! CaptchaService::verify($this->input('captcha_token'), $this->input('captcha_answer'))) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                'captcha_answer' => 'Resposta do desafio anti-bot incorreta. Tente novamente.',
            ]);
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }
}
