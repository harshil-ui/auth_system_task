<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActiveAndVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasVerifiedEmail() || !$user->isActive()) {
            auth()->logout();

            return redirect()
                ->route('login')
                ->withErrors('Your account is not active or email is not verified.');
        }

        return $next($request);
    }
}
