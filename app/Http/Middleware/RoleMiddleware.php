<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $userRole = session('user_role');

        if (!$userRole || !in_array($userRole, $roles, true)) {
            return redirect()->route('login')
                ->with('error', 'Akses ditolak. Silakan login dengan akun yang sesuai.');
        }

        return $next($request);
    }
}