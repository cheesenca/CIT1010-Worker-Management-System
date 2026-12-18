<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class LocationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            "location_name" => [
                "required", Rule::unique('locations', 'location_name')->where(function ($query) use ($request) 
                { 
                    return $query->where('province', $request->province)->where('postal_code', $request->postal_code);
                }
            )],
            "province" => "required",
            "postal_code" => ["required", "digits:5"],
        ]);

        return $next($request);
    }
}
