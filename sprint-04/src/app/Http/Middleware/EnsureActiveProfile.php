<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveProfile
{
    /**
     * Ensure the authenticated user has completed their promotion profile before accessing moderation.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || blank($user->promotion)) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'Veuillez renseigner votre promotion avant d\'accéder à la modération.');
        }

        return $next($request);
    }
}
