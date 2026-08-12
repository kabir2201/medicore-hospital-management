<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Only let logged-in admins (role 2) reach the admin panel routes.
     * Everyone else gets sent to the login page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || Auth::user()->role != '2') {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
