<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next, string ...$abilities): Response
    {
        $plainTextToken = $request->bearerToken();

        if (! $plainTextToken) {
            return $this->unauthorized('Missing bearer token.');
        }

        $apiToken = ApiToken::query()
            ->with(['user.roles', 'user.organization'])
            ->where('token_hash', ApiToken::hashToken($plainTextToken))
            ->first();

        if (! $apiToken || $apiToken->isExpired() || ! $apiToken->user) {
            return $this->unauthorized('Invalid or expired bearer token.');
        }

        foreach ($abilities as $ability) {
            if (! $apiToken->allows($ability)) {
                return response()->json([
                    'message' => 'This API token does not have the required ability.',
                    'required_ability' => $ability,
                ], 403);
            }
        }

        Auth::setUser($apiToken->user);
        $request->setUserResolver(fn () => $apiToken->user);
        $request->attributes->set('api_token', $apiToken);

        $apiToken->forceFill(['last_used_at' => now()])->saveQuietly();

        return $next($request);
    }

    private function unauthorized(string $message): JsonResponse
    {
        return response()->json(['message' => $message], 401);
    }
}
