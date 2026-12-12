<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTokenRequest;
use App\Services\TokenService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class TokenController extends Controller
{
    public function __construct(
        private readonly TokenService $tokenService
    ) {
    }

    /**
     * Display the authenticated user's Sanctum API tokens.
     */
    public function index(): View
    {
        $tokens = $this->tokenService->listUserTokens(Auth::user());

        return view('dashboard.tokens.index', compact('tokens'));
    }

    /**
     * Create a new Sanctum Personal Access Token and flash its plain text value once.
     */
    public function store(CreateTokenRequest $request): RedirectResponse
    {
        $token = $this->tokenService->createToken(
            Auth::user(),
            $request->validated('token_name')
        );

        return redirect()
            ->route('dashboard.tokens.index')
            ->with('success', 'Jeton API créé. Copiez-le maintenant, il ne sera plus affiché.')
            ->with('plain_text_token', $token->plainTextToken);
    }

    /**
     * Revoke one of the authenticated user's Sanctum tokens.
     */
    public function destroy(int $tokenId): RedirectResponse
    {
        $this->tokenService->revokeToken(Auth::user(), $tokenId);

        return redirect()
            ->route('dashboard.tokens.index')
            ->with('success', 'Jeton API révoqué avec succès.');
    }
}
