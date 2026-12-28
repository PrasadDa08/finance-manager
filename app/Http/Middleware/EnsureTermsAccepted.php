<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTermsAccepted
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->terms_accepted_at === null) {
            return response()->json([
                'success' => false,
                'message' => 'Please accept the Terms of Service and Privacy Policy to continue.',
                'code' => 'terms_not_accepted',
            ], 403);
        }
        
        return $next($request);
    }
}
