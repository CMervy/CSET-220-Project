<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleAccess
{
    public const ENFORCE = true;

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! self::ENFORCE) {
            return $next($request);
        }

        $user = Auth::user();

        if (! $user) {
            return redirect('/login');
        }

        $userRole = strtolower($user->role->name ?? '');

        if (! in_array($userRole, array_map('strtolower', $roles))) {
            abort(403, 'You do not have access to this page.');
        }

        return $next($request);
    }
}