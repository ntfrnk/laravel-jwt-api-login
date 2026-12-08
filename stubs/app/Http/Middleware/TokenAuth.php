<?php

namespace App\Http\Middleware;

use App\Classes\JWTAuth;
use App\Classes\ResponseMaker;
use Closure;
use Illuminate\Http\Request;

class TokenAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();
        $check = (new JWTAuth)->decode($token);
        
        if (isset($check->sub)) {
            $request->attributes->set('auth_user_id', $check->sub);

            return $next($request);
        }

        return ResponseMaker::error()
            ->message('Unauthorized')
            ->code(401)
            ->get();
    }
}
