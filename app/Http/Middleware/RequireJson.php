<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireJson
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $acceptable = $request->expectsJson()
            && (
                $request->isMethod('GET')
                || $request->isJson()
            );

        $response = null;

        if ($acceptable) {
            $response = $next($request);
        } else {
            $response = ApiResponse::error(
                'Only JSON requests are accepted.',
                null,
                415
            );
        }

        return $response;
    }
}