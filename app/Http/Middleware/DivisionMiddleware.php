<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class DivisionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->validate([
            "division_code" => ["required", "min:3", "max:3", Rule::unique("divisions")->ignore($request->id)],
            "division_name" => "required",
            "head_division" => ["required", Rule::unique("divisions")->ignore($request->id)],
            "contact_info" => ["required", "digits:6", "numeric", Rule::unique("divisions")->ignore($request->id)],
            "location" => "required",
        ]);

        return $next($request);
    }
}
