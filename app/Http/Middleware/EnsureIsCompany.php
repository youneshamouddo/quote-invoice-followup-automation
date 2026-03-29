<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsCompany
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('company.login');
        }

        if (! Auth::user()->isCompany()) {
            Auth::logout();
            return redirect()->route('company.login')->withErrors([
                'email' => 'Accès non autorisé.',
            ]);
        }

        return $next($request);
    }
}
