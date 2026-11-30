<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCleaningOfficer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isCleaningOfficer()) {
            return redirect()->route('home')->with('error', 'Halaman ini hanya dapat diakses saat kamu sedang bertugas sebagai petugas kebersihan hari ini.');
        }

        return $next($request);
    }
}
