<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiTokenLoginRequest;
use App\Services\TokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthTokenController extends Controller
{
    public function __construct(
        private readonly TokenService $tokenService
    ) {
    }

    /**
     * Issue a Sanctum Bearer token from valid credentials.
     */
    public function store(ApiTokenLoginRequest $request): JsonResponse
    {
        $token = $this->tokenService->issueApiToken(
            $request->validated('email'),
            $request->validated('password'),
            $request->validated('device_name') ?? 'api-client'
        );

        if ($token === null) {
            return response()->json([
                'message' => 'Identifiants invalides.',
            ], 401);
        }

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Revoke the current Sanctum access token.
     */
    public function destroy(Request $request): Response
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->noContent();
    }
}
