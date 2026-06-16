<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoleSession
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $sessionKey = match ($role) {
            'admin' => 'admin_id',
            'farmer' => 'farmer_id',
            'consumer' => 'consumer_id',
            default => null,
        };

        if (! $sessionKey || ! $request->session()->has($sessionKey)) {
            return redirect()->route('login.form')
                ->withErrors(['email' => 'Please log in with the correct account first.']);
        }

        return $next($request);
    }
}
