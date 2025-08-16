<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminEditorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is authenticated and is an admin
        if (auth()->check() && auth()->user()->hasRole(['Admin','Editor'])) {
            return $next($request); // Proceed to the next middleware or the controller
        }

        // dd("that naing");
        // If the user is not an admin, redirect them to the homepage or another page
        return redirect()->route('dashboard')->with('error', 'You do not have admin access.');
    }
}
