<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $service
    ) {
    }

    public function register(
        RegisterRequest $request
    ): JsonResponse {
        $data = $this->service->register(
            $request->validated()
        );

        return ApiResponse::success(
            'Registration successful.',
            $data,
            201
        );
    }

    public function login(
        LoginRequest $request
    ): JsonResponse {
        $data = $this->service->login(
            $request->validated()
        );

        return ApiResponse::success(
            'Login successful.',
            $data
        );
    }

    public function profile(
        Request $request
    ): JsonResponse {
        $data = $request->user();

        return ApiResponse::success(
            'Profile retrieved.',
            $data
        );
    }

    public function logout(
        Request $request
    ): JsonResponse {
        $token = $request->attributes->get('auth_token');

        $this->service->logout($token);

        return ApiResponse::success(
            'Logout successful.'
        );
    }
}