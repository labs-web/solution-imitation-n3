<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {
    }

    /**
     * Display the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate an existing user.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants invalides. Vérifiez votre email et votre mot de passe.']);
        }

        $request->session()->regenerate();

        return redirect()
            ->intended(route('dashboard.articles.index'))
            ->with('success', 'Connexion réussie.');
    }

    /**
     * Display the registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new laureate and sign them in.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $this->userService->registerLaureate($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard.articles.index')
            ->with('success', 'Compte créé avec succès. Bienvenue !');
    }

    /**
     * Log the user out and invalidate the session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Vous êtes déconnecté.');
    }
}
