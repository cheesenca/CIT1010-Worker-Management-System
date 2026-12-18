<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class PositionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            "position_code" => ["required", "min:3", "max:3", Rule::unique("positions")->ignore($request->id)],
            "position_name" => "required",
            "position_status" => "required",
            "start_date" => "required",
            "division" => "required",
        ]);

        return $next($request);
    }
}
