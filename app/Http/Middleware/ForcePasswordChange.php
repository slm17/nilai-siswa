<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        $allowed = [
            'password.change.form',
            'password.change.update',
            'logout',
        ];

        if ($user->must_change_password) {
            $routeName = optional($request->route())->getName();
            if (! in_array($routeName, $allowed, true)) {
                return redirect()
                    ->route('password.change.form')
                    ->with('status', 'Silakan ganti password terlebih dahulu.');
            }
        }

        return $next($request);
    }
}
