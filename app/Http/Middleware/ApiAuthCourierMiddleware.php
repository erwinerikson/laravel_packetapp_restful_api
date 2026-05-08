<?php

namespace App\Http\Middleware;

use App\Models\Courier;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthCourierMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response {

        $token = $request->header('TOKEN_API_KEY');
        $authenticate = true;

        if (!$token) {
            $authenticate = false;
        }

        $courier = Courier::where('token', $token)->first();
        if (!$courier) {
            $authenticate = false;
        } else {
            Auth::login($courier);
        }

        if ($authenticate) {
            return $next($request);
        } else {
            return response()->json([
                "header" => [
                    "statusCode" => 401,
                    "responseType" => "application/json"
                ],
                "message" => "Unauthorized",
                "data" => null
            ])->setStatusCode(401);
        }
    }
}
