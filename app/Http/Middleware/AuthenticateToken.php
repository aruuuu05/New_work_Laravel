<?php

namespace App\Http\Middleware;

use App\Models\AuthToken;
use App\Models\User;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateToken
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $response = null;

        $plainToken = $request->bearerToken();

        $token = null;

        if ($plainToken) {
            $token = AuthToken::where(
                'token_hash',
                hash('sha256', $plainToken)
            )
                ->whereNull('revoked_at')
                ->first();
        }

        $validToken = $token
            && (
                !$token->expires_at
                || $token->expires_at->isFuture()
            );

        if (!$validToken) {
            $response = ApiResponse::error(
                'Unauthenticated.',
                null,
                401
            );
        } else {
            $user = User::find($token->user_id);

            if (!$user) {
                $response = ApiResponse::error(
                    'Unauthenticated.',
                    null,
                    401
                );
            } else {
                $token->update([
                    'last_used_at' => now(),
                ]);

                $request->setUserResolver(
                    fn (): User => $user
                );

                $request->attributes->set(
                    'auth_token',
                    $token
                );

                $response = $next($request);
            }
        }

        return $response;
    }
}