<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCanteenOfficer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isCanteenOfficer()) {
            return redirect()->route('home')->with('error', 'Halaman ini hanya dapat diakses saat kamu sedang bertugas sebagai petugas kantin hari ini.');
        }

        return $next($request);
    }
}
