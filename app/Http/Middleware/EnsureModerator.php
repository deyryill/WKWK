<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureModerator
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || (int) Auth::user()->role !== 1) {
            abort(403, 'Akses khusus Admin/Moderator.');
        }

        return $next($request);
    }
}
