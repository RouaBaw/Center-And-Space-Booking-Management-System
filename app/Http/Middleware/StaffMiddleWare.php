<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffMiddleWare
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response

    {
    $user = $request->user();
    if(!$user || !in_array($user->type,['employee','super_admin'])){
        return response()->json(['message'=>'Unauthorized User'],403);
    }
        return $next($request);
    }
}
