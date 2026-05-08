<?php

namespace App\Http\Middleware;

use App\Models\Seller;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiAuthSellerMiddleware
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

        $seller = Seller::where('token', $token)->first();
        if (!$seller) {
            $authenticate = false;
        } else {
            Auth::login($seller);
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
