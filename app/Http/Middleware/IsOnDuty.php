<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsOnDuty
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isOfficer()) {
            return redirect()->route('home')->with('error', 'Kamu tidak memiliki jadwal bertugas aktif hari ini.');
        }

        return $next($request);
    }
}
