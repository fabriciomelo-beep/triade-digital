<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Esta conta foi desativada. Procure a secretaria da escola.',
            ]);
        }

        if (
            $request->user()?->must_change_password
            && ! $request->routeIs('password.edit', 'password.update', 'privacy', 'terms', 'logout')
        ) {
            return redirect()->route('password.edit');
        }

        return $next($request);
    }
}
