<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CaptchaService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Register', [
            'captcha' => CaptchaService::generate(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // Honeypot tripwire.
        if ($request->filled('website')) {
            abort(422, 'Requisição bloqueada.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'captcha_token' => ['required', 'string'],
            'captcha_answer' => ['required', 'string', 'max:10'],
            'website' => ['nullable', 'size:0'],
        ], [
            'captcha_token.required' => 'Desafio anti-bot ausente. Recarregue a página.',
            'captcha_answer.required' => 'Resolva o desafio anti-bot para continuar.',
        ]);

        if (! CaptchaService::verify($request->input('captcha_token'), $request->input('captcha_answer'))) {
            throw ValidationException::withMessages([
                'captcha_answer' => 'Resposta do desafio anti-bot incorreta. Tente novamente.',
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
