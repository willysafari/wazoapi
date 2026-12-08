<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // $user = $request->user();
        // if (!$user || !in_array($user->role, $roles)) {
        //     return response()->json(['message' => 'Unauthorized because of role'], 403);
        // }

        // return $next($request);

        if(!Auth::check()){
            // Additional logic if needed
            return response()->json(['message' => 'Unauthorized'], 403);    
        }
        $user = Auth::user();

        if(!in_array($user->role, $roles)){
            return response()->json(['message' => 'Unauthorized because of role'], 403);
        }

        return $next($request);

    }
}
