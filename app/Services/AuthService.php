<?php

namespace App\Services;

use App\Models\AuthToken;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create($data);

        $result = $this->issueToken(
            $user,
            'registration'
        );

        return $result;
    }

    public function login(array $data): array
    {
        $user = User::where(
            'email',
            $data['email']
        )->first();

        $validCredentials = $user
            && Hash::check(
                $data['password'],
                $user->password
            );

        if (!$validCredentials) {
            throw new AuthenticationException(
                'Invalid email or password.'
            );
        }

        $result = $this->issueToken(
            $user,
            'login'
        );

        return $result;
    }

    public function logout(AuthToken $token): void
    {
        $token->update([
            'revoked_at' => now(),
        ]);
    }

    private function issueToken(
        User $user,
        string $name
    ): array {
        $plainToken = Str::random(80);

        $token = AuthToken::create([
            'user_id' => (string) $user->id,
            'name' => $name,
            'token_hash' => hash(
                'sha256',
                $plainToken
            ),
            'expires_at' => now()->addMinutes(
                (int) config('auth.token_ttl', 1440)
            ),
            'revoked_at' => null,
        ]);

        $result = [
            'token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->expires_at,
            'user' => $user,
        ];

        return $result;
    }
}